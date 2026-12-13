<section class="page-heading">
    <div><p class="eyebrow">MANEJO DO REBANHO</p><h1>Pesquisa de lotes</h1><p class="muted">Consulte localização, composição e datas de manejo.</p></div>
    <a class="btn btn-primary" href="index.php?page=lot_form">＋ Novo lote</a>
</section>
<form class="panel filter-panel no-print" method="get"><input type="hidden" name="page" value="lots">
    <div class="filter-grid">
        <label>Nome do lote<input class="form-control" name="nome_lote" value="<?= h($_GET['nome_lote'] ?? '') ?>"></label>
        <label>Pasto / status<select class="form-select" name="status"><option value="">Todos</option><?php foreach (option_values('status_lote') as $value): ?><option <?= ($_GET['status'] ?? '') === $value ? 'selected' : '' ?>><?= h($value) ?></option><?php endforeach; ?></select></label>
        <label>Gênero<select class="form-select" name="genero"><option value="">Todos</option><?php foreach (option_values('genero_lote') as $value): ?><option <?= ($_GET['genero'] ?? '') === $value ? 'selected' : '' ?>><?= h($value) ?></option><?php endforeach; ?></select></label>
        <?php foreach (['ultima_pesagem' => 'Última pesagem', 'ultima_vacina' => 'Última vacina'] as $field => $label): ?>
            <label><?= $label ?> desde<input class="form-control" type="date" name="<?= $field ?>_de" value="<?= h($_GET[$field . '_de'] ?? '') ?>"></label>
            <label><?= $label ?> até<input class="form-control" type="date" name="<?= $field ?>_ate" value="<?= h($_GET[$field . '_ate'] ?? '') ?>"></label>
        <?php endforeach; ?>
    </div>
    <div class="filter-actions"><button class="btn btn-primary">Filtrar</button><a class="btn btn-light" href="index.php?page=lots">Limpar</a></div>
</form>
<section class="panel table-panel">
    <div class="panel-heading"><div><p class="eyebrow">RESULTADOS</p><h2>Lotes cadastrados</h2></div><span class="result-count"><?= count($data['lots']) ?> lote(s)</span></div>
    <div class="table-responsive"><table class="table align-middle data-table"><thead><tr><th>Lote</th><th>Gênero</th><th>Cabeças</th><th>Ativos vinculados</th><th>Pasto / status</th><th>Peso médio</th><th>Última pesagem</th><th>Última vacina</th><th>Ações</th></tr></thead>
    <tbody><?php foreach ($data['lots'] as $lot): ?><tr><td><strong><?= h($lot['nome_lote']) ?></strong></td><td><?= h($lot['genero'] ?: '—') ?></td><td><?= (int)$lot['quantidade'] ?></td><td><?= (int)$lot['ativos'] ?></td><td><?= h($lot['status'] ?: '—') ?></td><td><?= $lot['peso_medio'] !== null ? number_format((float)$lot['peso_medio'], 2, ',', '.') . ' kg' : '—' ?></td><td><?= h($lot['ultima_pesagem'] ?: '—') ?></td><td><?= h($lot['ultima_vacina'] ?: '—') ?></td><td><a class="btn btn-sm btn-light" href="index.php?page=lot_form&id=<?= (int)$lot['id'] ?>">Abrir</a></td></tr><?php endforeach; ?></tbody></table></div>
    <?php if (!$data['lots']): ?><p class="empty-state">Nenhum lote corresponde aos filtros.</p><?php endif; ?>
    <div class="table-footer">Total filtrado: <strong><?= count($data['lots']) ?> lote(s)</strong></div>
</section>
