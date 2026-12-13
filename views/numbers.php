<?php
$animalsByNumber = [];
$largestNumber = 0;
foreach ($data['animals'] as $animal) {
    if (ctype_digit((string)$animal['numero'])) {
        $key = (int)$animal['numero'];
        $animalsByNumber[$key] = $animal;
        $largestNumber = max($largestNumber, $key);
    }
}
$requestedCount = max(200, min(5000, (int)($_GET['total'] ?? 200)));
$count = min(5000, max($requestedCount, $largestNumber));
?>
<section class="page-heading"><div><p class="eyebrow">IDENTIFICAÇÃO</p><h1>Mapa de brincos</h1><p class="muted">Consulte os números em uso, disponíveis e inativos.</p></div><a class="btn btn-primary" href="index.php?page=animal_form">＋ Cadastrar animal</a></section>
<section class="panel">
    <div class="panel-heading"><div><p class="eyebrow">NUMERAÇÃO</p><h2>Brincos de 001 a <?= h(str_pad((string)$count, 3, '0', STR_PAD_LEFT)) ?></h2></div>
        <form class="number-range no-print" method="get"><input type="hidden" name="page" value="numbers"><label for="number-total">Expandir até</label><input id="number-total" class="form-control" type="number" min="200" max="5000" name="total" value="<?= $count ?>"><button class="btn btn-light">Aplicar</button></form>
    </div>
    <div class="legend"><span><i class="legend-dot live"></i>Em uso · vivo</span><span><i class="legend-dot free"></i>Disponível</span><span><i class="legend-dot inactive"></i>Inativo</span></div>
    <div class="number-grid"><?php for ($number = 1; $number <= $count; $number++):
        $animal = $animalsByNumber[$number] ?? null;
        $class = !$animal ? 'number-free' : ($animal['status'] === 'VIVO' ? 'number-live' : 'number-inactive');
        $href = $animal ? 'index.php?page=animal_form&id=' . (int)$animal['id'] : 'index.php?page=animal_form&numero=' . rawurlencode(str_pad((string)$number, 3, '0', STR_PAD_LEFT));
    ?><a class="number-tile <?= $class ?>" href="<?= h($href) ?>" title="<?= $animal ? h($animal['status'] . ' · ' . $animal['genero']) : 'Cadastrar brinco disponível' ?>"><?= h(str_pad((string)$number, 3, '0', STR_PAD_LEFT)) ?></a><?php endfor; ?></div>
</section>
