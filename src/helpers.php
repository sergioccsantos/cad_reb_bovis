<?php
declare(strict_types=1);

function h(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $page, array $params = []): never
{
    $query = http_build_query(['page' => $page] + $params);
    header('Location: index.php?' . $query);
    exit;
}

function option_values(string $type): array
{
    $statement = db()->prepare('SELECT valor FROM parametros_sistema WHERE tipo = :tipo ORDER BY ordem, valor');
    $statement->execute(['tipo' => $type]);
    return array_column($statement->fetchAll(), 'valor');
}

function add_option(string $type, string $value): void
{
    $statement = db()->prepare('INSERT INTO parametros_sistema (tipo, valor, ordem) VALUES (:tipo, :valor, 999)');
    $statement->execute(['tipo' => $type, 'valor' => $value]);
}

function age_bracket(?string $birthDate, string $gender): ?string
{
    if (!$birthDate) {
        return null;
    }
    try {
        $birth = new DateTimeImmutable($birthDate);
    } catch (Throwable) {
        return null;
    }
    $today = new DateTimeImmutable('today');
    if ($birth > $today) {
        return null;
    }
    $months = ((int)$today->format('Y') - (int)$birth->format('Y')) * 12
        + (int)$today->format('n') - (int)$birth->format('n');
    if ((int)$today->format('j') < (int)$birth->format('j')) {
        $months--;
    }
    if ($gender === 'FEMEA' && $months <= 2) {
        return '0 A 2 MESES';
    }
    if ($gender === 'FEMEA' && $months <= 8) {
        return '3 A 8 MESES';
    }
    if ($gender === 'FEMEA' && $months <= 12) {
        return '9 A 12 MESES';
    }
    if ($months <= 12) {
        return '0 A 12 MESES';
    }
    if ($months <= 24) {
        return '13 A 24 MESES';
    }
    if ($months <= 36) {
        return '25 A 36 MESES';
    }
    return 'ACIMA DE 36 MESES';
}

function valid_date_input(string $value): bool
{
    if ($value === '') {
        return true;
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}

function animal_filters(array $input): array
{
    $where = [];
    $params = [];
    $fields = [
        'numero' => 'a.numero',
        'lote_id' => 'a.lote_id',
        'genero' => 'a.genero',
        'cor_raca' => 'a.cor_raca',
        'marca' => 'a.marca',
        'faixa_idade' => 'a.faixa_idade',
        'origem' => 'a.origem',
        'status' => 'a.status',
    ];
    foreach ($fields as $key => $column) {
        $value = trim((string)($input[$key] ?? ''));
        if ($value !== '') {
            $where[] = $key === 'numero' || $key === 'cor_raca' || $key === 'origem'
                ? "$column LIKE :$key" : "$column = :$key";
            $params[$key] = in_array($key, ['numero', 'cor_raca', 'origem'], true) ? '%' . $value . '%' : $value;
        }
    }
    foreach (['entrada' => 'a.entrada', 'nascimento' => 'a.nascimento'] as $dateKey => $column) {
        foreach (['de' => '>=', 'ate' => '<='] as $bound => $operator) {
            $key = $dateKey . '_' . $bound;
            $value = trim((string)($input[$key] ?? ''));
            if ($value !== '') {
                $where[] = "$column $operator :$key";
                $params[$key] = $value;
            }
        }
    }
    return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
}

function filtered_animals(array $input): array
{
    [$where, $params] = animal_filters($input);
    $statement = db()->prepare(
        'SELECT a.*, l.nome_lote FROM animais a LEFT JOIN lotes l ON l.id = a.lote_id' .
        $where . ' ORDER BY a.numero'
    );
    $statement->execute($params);
    return $statement->fetchAll();
}

function lot_filters(array $input): array
{
    $where = [];
    $params = [];
    foreach (['nome_lote' => 'nome_lote', 'status' => 'status', 'genero' => 'genero'] as $key => $column) {
        $value = trim((string)($input[$key] ?? ''));
        if ($value !== '') {
            $where[] = "$column LIKE :$key";
            $params[$key] = '%' . $value . '%';
        }
    }
    foreach (['ultima_pesagem', 'ultima_vacina'] as $column) {
        foreach (['de' => '>=', 'ate' => '<='] as $bound => $operator) {
            $key = $column . '_' . $bound;
            $value = trim((string)($input[$key] ?? ''));
            if ($value !== '') {
                $where[] = "$column $operator :$key";
                $params[$key] = $value;
            }
        }
    }
    return [$where ? ' WHERE ' . implode(' AND ', $where) : '', $params];
}

function distinct_animal_values(string $column): array
{
    $allowed = ['cor_raca', 'origem'];
    if (!in_array($column, $allowed, true)) {
        return [];
    }
    return array_column(db()->query("SELECT DISTINCT $column FROM animais WHERE $column IS NOT NULL AND $column <> '' ORDER BY $column")->fetchAll(), $column);
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $provided = (string)($_POST['csrf_token'] ?? '');
    if (!hash_equals(csrf_token(), $provided)) {
        http_response_code(400);
        exit('Token de segurança inválido. Atualize a página e tente novamente.');
    }
}
