<section class="page-heading">
    <div><p class="eyebrow">FAZENDA VELHO OESTE · PAINEL</p><h1>Bom dia, bem-vindo de volta.</h1><p class="muted">Acompanhe o rebanho e acesse rapidamente as rotinas da fazenda.</p></div>
    <a class="btn btn-primary" href="index.php?page=animal_form">＋ Cadastrar animal</a>
</section>
<section class="metrics-grid">
    <article class="metric-card metric-primary"><span class="metric-label">Animais ativos</span><strong><?= number_format($data['active'], 0, ',', '.') ?></strong><span>rebanho vivo</span><span class="metric-icon">🐄</span></article>
    <article class="metric-card"><span class="metric-label">Machos</span><strong><?= number_format($data['males'], 0, ',', '.') ?></strong><span>ativos</span><span class="metric-icon">♂</span></article>
    <article class="metric-card"><span class="metric-label">Fêmeas</span><strong><?= number_format($data['females'], 0, ',', '.') ?></strong><span>ativas</span><span class="metric-icon">♀</span></article>
    <article class="metric-card"><span class="metric-label">Lotes ativos</span><strong><?= number_format($data['lots'], 0, ',', '.') ?></strong><span>em manejo</span><span class="metric-icon">▦</span></article>
    <article class="metric-card"><span class="metric-label">Vendidos / mortos</span><strong><?= number_format($data['inactive'], 0, ',', '.') ?></strong><span>registros inativos</span><span class="metric-icon">↗</span></article>
</section>
<div class="row g-4 mt-2">
    <section class="col-xl-7">
        <div class="panel h-100">
            <div class="panel-heading"><div><p class="eyebrow">ATALHOS</p><h2>O que você precisa fazer?</h2></div></div>
            <div class="shortcut-grid">
                <a class="shortcut" href="index.php?page=animal_form"><span class="shortcut-icon">＋</span><strong>Cadastrar animal</strong><small>Incluir ou editar uma ficha</small></a>
                <a class="shortcut" href="index.php?page=lot_form"><span class="shortcut-icon">▦</span><strong>Cadastrar lote</strong><small>Organizar o rebanho por lote</small></a>
                <a class="shortcut" href="index.php?page=animals"><span class="shortcut-icon">⌕</span><strong>Pesquisar animais</strong><small>Filtros e consulta detalhada</small></a>
                <a class="shortcut" href="index.php?page=lots"><span class="shortcut-icon">⌕</span><strong>Pesquisar lotes</strong><small>Localização e pesagens</small></a>
                <a class="shortcut" href="index.php?page=numbers"><span class="shortcut-icon">▦</span><strong>Mapa de brincos</strong><small>Disponibilidade de numeração</small></a>
                <a class="shortcut" href="index.php?page=print"><span class="shortcut-icon">▤</span><strong>Relatório</strong><small>Imprimir ou exportar CSV</small></a>
            </div>
        </div>
    </section>
    <section class="col-xl-5">
        <div class="panel h-100">
            <div class="panel-heading"><div><p class="eyebrow">ACOMPANHAMENTO</p><h2>Faixa etária do rebanho</h2></div><a href="index.php?page=animals" class="text-link">Ver animais →</a></div>
            <?php $maxAge = max([1, ...array_map(static fn($row) => (int)$row['total'], $data['ages'])]); ?>
            <?php if (!$data['ages']): ?><p class="empty-state">Cadastre animais para visualizar a distribuição.</p><?php endif; ?>
            <?php foreach ($data['ages'] as $row): ?>
                <div class="bar-row"><div><span><?= h($row['nome']) ?></span><strong><?= (int)$row['total'] ?></strong></div><div class="bar-track"><span style="width:<?= round((int)$row['total'] / $maxAge * 100) ?>%"></span></div></div>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<section class="panel mt-4">
    <div class="panel-heading"><div><p class="eyebrow">MANEJO</p><h2>Rebanho por pasto</h2></div><a href="index.php?page=lots" class="text-link">Todos os lotes →</a></div>
    <div class="pasture-grid">
        <?php if (!$data['pastures']): ?><p class="empty-state">Nenhum lote cadastrado.</p><?php endif; ?>
        <?php foreach ($data['pastures'] as $row): ?><div class="pasture-card"><span><?= h($row['nome']) ?></span><strong><?= (int)$row['total'] ?></strong><small>lote(s)</small></div><?php endforeach; ?>
    </div>
</section>
