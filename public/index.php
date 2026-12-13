<?php
declare(strict_types=1);
require dirname(__DIR__) . '/src/bootstrap.php';

$page = (string)($_GET['page'] ?? 'dashboard');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$pdo = db();

function flash(string $message, string $kind = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'kind' => $kind];
}

function post_value(string $key): string
{
    return trim((string)($_POST[$key] ?? ''));
}

if ($method === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? '');
    try {
        if ($action === 'animal_save') {
            $id = (int)($_POST['id'] ?? 0);
            $number = post_value('numero');
            if ($number !== '' && ctype_digit($number)) {
                $number = str_pad($number, 3, '0', STR_PAD_LEFT);
            }
            $gender = post_value('genero');
            $birthInput = post_value('nascimento');
            $entryInput = post_value('entrada');
            if (!valid_date_input($birthInput) || !valid_date_input($entryInput)) {
                throw new InvalidArgumentException('Informe datas válidas para nascimento e entrada.');
            }
            $birth = $birthInput ?: null;
            $age = $birth ? age_bracket($birth, $gender) : (post_value('faixa_idade') ?: null);
            $lotId = (int)($_POST['lote_id'] ?? 0) ?: null;
            if ($number === '' || !in_array($gender, option_values('genero_animal'), true)) {
                throw new InvalidArgumentException('Número e gênero válidos são obrigatórios.');
            }
            if (strlen($number) > 20) {
                throw new InvalidArgumentException('O número/brinco deve ter no máximo 20 caracteres.');
            }
            if ($birth && !$age) {
                throw new InvalidArgumentException('A data de nascimento não pode estar no futuro ou ser inválida.');
            }
            $allowedAges = $gender === 'FEMEA'
                ? ['0 A 2 MESES','3 A 8 MESES','9 A 12 MESES','13 A 24 MESES','25 A 36 MESES','ACIMA DE 36 MESES']
                : ['0 A 12 MESES','13 A 24 MESES','25 A 36 MESES','ACIMA DE 36 MESES'];
            if ($age !== null && !in_array($age, $allowedAges, true)) {
                throw new InvalidArgumentException('Selecione uma faixa etária válida para o gênero informado.');
            }
            $brand = post_value('marca');
            if ($brand !== '' && !in_array($brand, option_values('marca'), true)) {
                throw new InvalidArgumentException('Selecione uma marca cadastrada nas listas do sistema.');
            }
            if ($lotId !== null) {
                $lotExists = $pdo->prepare('SELECT 1 FROM lotes WHERE id=:id');
                $lotExists->execute(['id' => $lotId]);
                if (!$lotExists->fetchColumn()) {
                    throw new InvalidArgumentException('O lote selecionado não existe.');
                }
            }
            $values = [
                'numero' => $number, 'lote_id' => $lotId, 'genero' => $gender,
                'cor_raca' => post_value('cor_raca') ?: null, 'marca' => $brand ?: null,
                'nascimento' => $birth, 'faixa_idade' => $age, 'entrada' => $entryInput ?: null,
                'origem' => post_value('origem') ?: null, 'status' => post_value('status') ?: 'VIVO',
                'observacoes' => post_value('observacoes') ?: null,
            ];
            if (!in_array($values['status'], option_values('status_animal'), true)) {
                throw new InvalidArgumentException('Selecione um status de animal válido.');
            }
            if ($id > 0) {
                $values['id'] = $id;
                $pdo->prepare('UPDATE animais SET numero=:numero,lote_id=:lote_id,genero=:genero,cor_raca=:cor_raca,marca=:marca,nascimento=:nascimento,faixa_idade=:faixa_idade,entrada=:entrada,origem=:origem,status=:status,observacoes=:observacoes,updated_at=CURRENT_TIMESTAMP WHERE id=:id')->execute($values);
            } else {
                $pdo->prepare('INSERT INTO animais (numero,lote_id,genero,cor_raca,marca,nascimento,faixa_idade,entrada,origem,status,observacoes) VALUES (:numero,:lote_id,:genero,:cor_raca,:marca,:nascimento,:faixa_idade,:entrada,:origem,:status,:observacoes)')->execute($values);
            }
            flash('Animal salvo com sucesso.');
            redirect('animals');
        }
        if ($action === 'animal_delete') {
            $pdo->prepare('DELETE FROM animais WHERE id = :id')->execute(['id' => (int)($_POST['id'] ?? 0)]);
            flash('Animal excluído.');
            redirect('animals');
        }
        if ($action === 'lot_save') {
            $id = (int)($_POST['id'] ?? 0);
            $name = post_value('nome_lote');
            $quantityInput = post_value('quantidade');
            $quantity = filter_var($quantityInput, FILTER_VALIDATE_INT);
            if ($name === '' || strlen($name) > 100) {
                throw new InvalidArgumentException('O nome do lote é obrigatório.');
            }
            if ($quantity === false || $quantity < 0) {
                throw new InvalidArgumentException('Informe uma quantidade inteira igual ou maior que zero.');
            }
            foreach (['entrada', 'ultima_pesagem', 'ultima_vacina'] as $dateField) {
                if (!valid_date_input(post_value($dateField))) {
                    throw new InvalidArgumentException('Informe datas válidas no cadastro do lote.');
                }
            }
            $lotGender = post_value('genero');
            $lotStatus = post_value('status');
            if ($lotGender !== '' && !in_array($lotGender, option_values('genero_lote'), true)) {
                throw new InvalidArgumentException('Selecione um gênero de lote válido.');
            }
            if ($lotStatus !== '' && !in_array($lotStatus, option_values('status_lote'), true)) {
                throw new InvalidArgumentException('Selecione um pasto/status cadastrado.');
            }
            if (!empty($_POST['calcular_quantidade']) && $id > 0) {
                $count = $pdo->prepare("SELECT COUNT(*) FROM animais WHERE lote_id=:id AND status='VIVO'");
                $count->execute(['id' => $id]);
                $quantity = (int)$count->fetchColumn();
            }
            $totalText = str_replace(',', '.', post_value('peso_total'));
            if ($totalText !== '' && (!is_numeric($totalText) || (float)$totalText < 0)) {
                throw new InvalidArgumentException('Informe um peso total válido, igual ou maior que zero.');
            }
            $total = $totalText === '' ? null : (float)$totalText;
            $average = $quantity > 0 && $total !== null ? round($total / $quantity, 2) : null;
            $values = [
                'nome_lote' => $name, 'genero' => post_value('genero') ?: null,
                'quantidade' => $quantity, 'entrada' => post_value('entrada') ?: null,
                'status' => post_value('status') ?: null, 'peso_total' => $total,
                'peso_medio' => $average, 'ultima_pesagem' => post_value('ultima_pesagem') ?: null,
                'ultima_vacina' => post_value('ultima_vacina') ?: null,
                'observacoes' => post_value('observacoes') ?: null,
            ];
            if ($id > 0) {
                $values['id'] = $id;
                $pdo->prepare('UPDATE lotes SET nome_lote=:nome_lote,genero=:genero,quantidade=:quantidade,entrada=:entrada,status=:status,peso_total=:peso_total,peso_medio=:peso_medio,ultima_pesagem=:ultima_pesagem,ultima_vacina=:ultima_vacina,observacoes=:observacoes,updated_at=CURRENT_TIMESTAMP WHERE id=:id')->execute($values);
            } else {
                $pdo->prepare('INSERT INTO lotes (nome_lote,genero,quantidade,entrada,status,peso_total,peso_medio,ultima_pesagem,ultima_vacina,observacoes) VALUES (:nome_lote,:genero,:quantidade,:entrada,:status,:peso_total,:peso_medio,:ultima_pesagem,:ultima_vacina,:observacoes)')->execute($values);
            }
            flash('Lote salvo com sucesso.');
            redirect('lots');
        }
        if ($action === 'lot_delete') {
            $pdo->prepare('DELETE FROM lotes WHERE id = :id')->execute(['id' => (int)($_POST['id'] ?? 0)]);
            flash('Lote excluído. Os animais vinculados foram mantidos sem lote.');
            redirect('lots');
        }
        if ($action === 'param_add') {
            $type = post_value('tipo');
            $value = strtoupper(post_value('valor'));
            $types = ['status_lote', 'status_animal', 'marca', 'origem'];
            if (!in_array($type, $types, true) || $value === '') {
                throw new InvalidArgumentException('Informe uma categoria e um valor válidos.');
            }
            add_option($type, $value);
            flash('Opção adicionada.');
            redirect('settings');
        }
        if ($action === 'param_delete') {
            $pdo->prepare('DELETE FROM parametros_sistema WHERE id=:id')->execute(['id' => (int)($_POST['id'] ?? 0)]);
            flash('Opção removida.');
            redirect('settings');
        }
        throw new InvalidArgumentException('Ação não reconhecida.');
    } catch (InvalidArgumentException $exception) {
        flash($exception->getMessage(), 'error');
    } catch (PDOException $exception) {
        $message = str_contains(strtolower($exception->getMessage()), 'unique')
            || str_contains(strtolower($exception->getMessage()), 'duplicate')
            ? 'Já existe um registro com esse número ou nome de lote.'
            : 'Não foi possível salvar. Verifique os dados informados.';
        flash($message, 'error');
    }
    if (in_array($action, ['animal_save', 'lot_save'], true)) {
        $_SESSION['old_form'] = $_POST;
    }
    $returnParams = (int)($_POST['id'] ?? 0) > 0 ? ['id' => (int)$_POST['id']] : [];
    redirect($page, $returnParams);
}

if ($page === 'export_animals') {
    $rows = filtered_animals($_GET);
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="relatorio-animais.csv"');
    $output = fopen('php://output', 'w');
    fwrite($output, "\xEF\xBB\xBF");
    fputcsv($output, ['Numero', 'Lote', 'Genero', 'Cor_Raca', 'Marca', 'Nascimento', 'Idade', 'Entrada', 'Origem', 'Status', 'Observações'], ';');
    foreach ($rows as $animal) {
        fputcsv($output, [$animal['numero'], $animal['nome_lote'], $animal['genero'], $animal['cor_raca'], $animal['marca'], $animal['nascimento'], $animal['faixa_idade'], $animal['entrada'], $animal['origem'], $animal['status'], $animal['observacoes']], ';');
    }
    fclose($output);
    exit;
}

$titleMap = [
    'dashboard' => 'Visão geral', 'animals' => 'Pesquisa de animais', 'animal_form' => 'Ficha do animal',
    'lots' => 'Pesquisa de lotes', 'lot_form' => 'Ficha do lote', 'numbers' => 'Mapa de brincos',
    'print' => 'Relatório de animais', 'settings' => 'Listas do sistema',
];
if (!isset($titleMap[$page])) {
    http_response_code(404);
    $page = 'dashboard';
}
$title = $titleMap[$page];
$data = [];

if ($page === 'dashboard') {
    $data['active'] = (int)$pdo->query("SELECT COUNT(*) FROM animais WHERE status='VIVO'")->fetchColumn();
    $data['males'] = (int)$pdo->query("SELECT COUNT(*) FROM animais WHERE status='VIVO' AND genero='MACHO'")->fetchColumn();
    $data['females'] = (int)$pdo->query("SELECT COUNT(*) FROM animais WHERE status='VIVO' AND genero='FEMEA'")->fetchColumn();
    $data['lots'] = (int)$pdo->query("SELECT COUNT(*) FROM lotes WHERE status IS NULL OR status <> 'VENDIDO'")->fetchColumn();
    $data['inactive'] = (int)$pdo->query("SELECT COUNT(*) FROM animais WHERE status IN ('VENDIDO','MORTO')")->fetchColumn();
    $data['ages'] = $pdo->query("SELECT COALESCE(faixa_idade,'SEM FAIXA') AS nome, COUNT(*) AS total FROM animais WHERE status='VIVO' GROUP BY faixa_idade ORDER BY faixa_idade")->fetchAll();
    $data['pastures'] = $pdo->query("SELECT COALESCE(status,'SEM PASTO') AS nome, COUNT(*) AS total FROM lotes WHERE status IS NOT NULL AND status <> 'VENDIDO' GROUP BY status ORDER BY status")->fetchAll();
}
if ($page === 'animals' || $page === 'print') {
    $data['animals'] = filtered_animals($_GET);
    $data['lots'] = $pdo->query('SELECT id,nome_lote FROM lotes ORDER BY nome_lote')->fetchAll();
}
if ($page === 'animal_form') {
    $id = (int)($_GET['id'] ?? 0);
    $data['animal'] = $id ? $pdo->prepare('SELECT * FROM animais WHERE id=:id') : null;
    if ($id) {
        $data['animal']->execute(['id' => $id]);
        $data['animal'] = $data['animal']->fetch() ?: [];
    } else {
        $data['animal'] = [
            'numero' => (string)($_GET['numero'] ?? ''),
            'lote_id' => (string)($_GET['lote_id'] ?? ''),
            'genero' => 'FEMEA',
            'status' => 'VIVO',
        ];
    }
    $data['lots'] = $pdo->query('SELECT id,nome_lote FROM lotes ORDER BY nome_lote')->fetchAll();
    $data['races'] = distinct_animal_values('cor_raca');
    $data['origins'] = array_values(array_unique(array_merge(option_values('origem'), distinct_animal_values('origem'))));
}
if ($page === 'lots') {
    [$where, $params] = lot_filters($_GET);
    $statement = $pdo->prepare('SELECT l.*, (SELECT COUNT(*) FROM animais a WHERE a.lote_id=l.id AND a.status=\'VIVO\') AS ativos FROM lotes l' . $where . ' ORDER BY l.nome_lote');
    $statement->execute($params);
    $data['lots'] = $statement->fetchAll();
}
if ($page === 'lot_form') {
    $id = (int)($_GET['id'] ?? 0);
    $data['lot'] = ['quantidade' => 0];
    if ($id) {
        $statement = $pdo->prepare('SELECT * FROM lotes WHERE id=:id');
        $statement->execute(['id' => $id]);
        $data['lot'] = $statement->fetch() ?: [];
    }
    $data['animals'] = $id ? $pdo->prepare('SELECT * FROM animais WHERE lote_id=:id ORDER BY numero') : null;
    if ($id && $data['animals']) {
        $data['animals']->execute(['id' => $id]);
        $data['animals'] = $data['animals']->fetchAll();
    } else {
        $data['animals'] = [];
    }
}
if ($page === 'numbers') {
    $data['animals'] = $pdo->query('SELECT id,numero,status,genero FROM animais ORDER BY numero')->fetchAll();
}
if ($page === 'settings') {
    $data['parameters'] = $pdo->query('SELECT * FROM parametros_sistema ORDER BY tipo,ordem,valor')->fetchAll();
}
if (in_array($page, ['animal_form', 'lot_form'], true) && isset($_SESSION['old_form'])) {
    $oldForm = $_SESSION['old_form'];
    unset($_SESSION['old_form']);
    $data[$page === 'animal_form' ? 'animal' : 'lot'] = array_merge(
        $data[$page === 'animal_form' ? 'animal' : 'lot'],
        $oldForm
    );
}

$flashMessage = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
require dirname(__DIR__) . '/views/layout.php';
