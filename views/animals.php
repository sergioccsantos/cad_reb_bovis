<section class="page-heading">
    <div><p class="eyebrow">REBANHO</p><h1>Pesquisa de animais</h1><p class="muted">Combine os filtros para encontrar rapidamente uma ficha.</p></div>
    <a class="btn btn-primary" href="index.php?page=animal_form">＋ Novo animal</a>
</section>
<form class="panel filter-panel no-print" method="get">
    <input type="hidden" name="page" value="animals">
    <div class="filter-grid">
        <label>Número / brinco<input class="form-control" name="numero" value="<?= h($_GET['numero'] ?? '') ?>" placeholder="Ex.: 001"></label>
        <label>Lote<select class="form-select" name="lote_id"><option value="">Todos</option><?php foreach ($data['lots'] as $lot): ?><option value="<?= (int)$lot['id'] ?>" <?= (string)($_GET['lote_id'] ?? '') === (string)$lot['id'] ? 'selected' : '' ?>><?= h($lot['nome_lote']) ?></option><?php endforeach; ?></select></label>
        <label>Gênero<select class="form-select" name="genero"><option value="">Todos</option><?php foreach (option_values('genero_animal') as $value): ?><option <?= ($_GET['genero'] ?? '') === $value ? 'selected' : '' ?>><?= h($value) ?></option><?php endforeach; ?></select></label>
        <label>Cor / raça<input class="form-control" name="cor_raca" list="race-options" value="<?= h($_GET['cor_raca'] ?? '') ?>"><datalist id="race-options"><?php foreach (distinct_animal_values('cor_raca') as $v): ?><option value="<?= h($v) ?>"><?php endforeach; ?></datalist></label>
        <label>Marca<select class="form-select" name="marca"><option value="">Todas</option><?php foreach (option_values('marca') as $value): ?><option <?= ($_GET['marca'] ?? '') === $value ? 'selected' : '' ?>><?= h($value) ?></option><?php endforeach; ?></select></label>
        <label>Faixa de idade<select class="form-select" name="faixa_idade"><option value="">Todas</option><?php foreach (array_unique(array_merge(['0 A 12 MESES','0 A 2 MESES','3 A 8 MESES','9 A 12 MESES','13 A 24 MESES','25 A 36 MESES','ACIMA DE 36 MESES'], array_column($data['animals'], 'faixa_idade'))) as $value): ?><?php if ($value): ?><option <?= ($_GET['faixa_idade'] ?? '') === $value ? 'selected' : '' ?>><?= h($value) ?></option><?php endif; ?><?php endforeach; ?></select></label>
        <label>Origem<input class="form-control" name="origem" list="origin-options" value="<?= h($_GET['origem'] ?? '') ?>"><datalist id="origin-options"><?php foreach (array_unique(array_merge(option_values('origem'), distinct_animal_values('origem'))) as $v): ?><option value="<?= h($v) ?>"><?php endforeach; ?></datalist></label>
        <label>Status<select class="form-select" name="status"><option value="">Todos</option><?php foreach (option_values('status_animal') as $value): ?><option <?= ($_GET['status'] ?? '') === $value ? 'selected' : '' ?>><?= h($value) ?></option><?php endforeach; ?></select></label>
        <label>Entrada a partir de<input class="form-control" type="date" name="entrada_de" value="<?= h($_GET['entrada_de'] ?? '') ?>"></label>
        <label>Entrada até<input class="form-control" type="date" name="entrada_ate" value="<?= h($_GET['entrada_ate'] ?? '') ?>"></label>
        <label>Nascimento a partir de<input class="form-control" type="date" name="nascimento_de" value="<?= h($_GET['nascimento_de'] ?? '') ?>"></label>
        <label>Nascimento até<input class="form-control" type="date" name="nascimento_ate" value="<?= h($_GET['nascimento_ate'] ?? '') ?>"></label>
    </div>
    <div class="filter-actions"><button class="btn btn-primary">Filtrar</button><a class="btn btn-light" href="index.php?page=animals">Limpar</a><a class="btn btn-outline-secondary ms-auto" href="<?= h('index.php?' . http_build_query(array_merge($_GET, ['page' => 'print']))) ?>">Imprimir / PDF</a></div>
</form>
<section class="panel table-panel">
    <div class="panel-heading"><div><p class="eyebrow">RESULTADOS</p><h2>Animais encontrados</h2></div><span class="result-count"><?= count($data['animals']) ?> registro(s)</span></div>
    <div class="table-responsive"><table class="table align-middle data-table">
        <thead><tr><th>Número</th><th>Lote</th><th>Gênero</th><th>Cor / raça</th><th>Marca</th><th>Idade</th><th>Origem</th><th>Status</th><th class="no-print">Ações</th></tr></thead>
        <tbody><?php foreach ($data['animals'] as $animal): ?><tr>
            <td><strong class="animal-number"><?= h($animal['numero']) ?></strong></td><td><?= h($animal['nome_lote'] ?: '—') ?></td><td><?= h($animal['genero']) ?></td><td><?= h($animal['cor_raca'] ?: '—') ?></td><td><?= h($animal['marca'] ?: '—') ?></td><td><?= h($animal['faixa_idade'] ?: '—') ?></td><td><?= h($animal['origem'] ?: '—') ?></td><td><span class="status-pill <?= $animal['status'] === 'VIVO' ? 'status-live' : 'status-inactive' ?>"><?= h($animal['status']) ?></span></td>
            <td class="no-print"><a class="btn btn-sm btn-light" href="index.php?page=animal_form&id=<?= (int)$animal['id'] ?>">Editar</a></td>
        </tr><?php endforeach; ?></tbody>
    </table></div>
    <?php if (!$data['animals']): ?><p class="empty-state">Nenhum animal corresponde aos filtros.</p><?php endif; ?>
    <div class="table-footer">Total filtrado: <strong><?= count($data['animals']) ?> animal(is)</strong></div>
</section>
