<?php $exportQuery = http_build_query(array_merge($_GET, ['page' => 'export_animals'])); ?>
<section class="page-heading no-print">
    <div><p class="eyebrow">RELATÓRIOS</p><h1>Relatório de animais</h1><p class="muted">Visualização pronta para impressão ou salvamento em PDF.</p></div>
    <div class="d-flex gap-2"><a class="btn btn-outline-secondary" href="index.php?<?= h($exportQuery) ?>">Exportar CSV</a><button class="btn btn-primary" type="button" onclick="window.print()">Imprimir / Salvar PDF</button></div>
</section>
<article class="print-sheet">
    <header class="print-header"><div class="print-brand"><span class="brand-mark">VO</span><div><h1>FAZENDA VELHO OESTE</h1><p>CAS Saints · Saints Agro</p></div></div><div class="emission">Emitido em<br><strong><?= h(date('d/m/Y H:i')) ?></strong></div></header>
    <div class="print-title"><h2>Relatório de animais</h2><p><?= count($data['animals']) ?> registro(s) · filtros aplicados conforme pesquisa</p></div>
    <div class="table-responsive"><table class="table table-bordered table-sm print-table"><thead><tr><th>Número</th><th>Lote</th><th>Gênero</th><th>Cor / raça</th><th>Marca</th><th>Nascimento</th><th>Idade</th><th>Entrada</th><th>Origem</th><th>Status</th><th>Observações</th></tr></thead>
    <tbody><?php foreach ($data['animals'] as $animal): ?><tr><td><?= h($animal['numero']) ?></td><td><?= h($animal['nome_lote'] ?: '—') ?></td><td><?= h($animal['genero']) ?></td><td><?= h($animal['cor_raca'] ?: '—') ?></td><td><?= h($animal['marca'] ?: '—') ?></td><td><?= h($animal['nascimento'] ?: '—') ?></td><td><?= h($animal['faixa_idade'] ?: '—') ?></td><td><?= h($animal['entrada'] ?: '—') ?></td><td><?= h($animal['origem'] ?: '—') ?></td><td><?= h($animal['status']) ?></td><td><?= h($animal['observacoes'] ?: '') ?></td></tr><?php endforeach; ?></tbody></table></div>
    <?php if (!$data['animals']): ?><p class="empty-state">Nenhum registro para imprimir.</p><?php endif; ?>
    <footer class="print-footer">Fazenda Velho Oeste <span>·</span> <?= count($data['animals']) ?> animal(is)</footer>
</article>
