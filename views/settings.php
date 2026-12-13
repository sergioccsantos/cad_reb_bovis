<?php
$typeLabels = ['status_lote'=>'Pasto / status de lote', 'status_animal'=>'Status de animal', 'marca'=>'Marcas', 'origem'=>'Origens'];
$groups = [];
foreach ($data['parameters'] as $parameter) {
    $groups[$parameter['tipo']][] = $parameter;
}
?>
<section class="page-heading"><div><p class="eyebrow">CONFIGURAÇÃO</p><h1>Listas do sistema</h1><p class="muted">Mantenha opções de pastos, status, marcas e origens sem alterar o código.</p></div></section>
<div class="row g-4">
    <div class="col-lg-5"><form method="post" class="panel form-panel">
        <h2>Adicionar opção</h2><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="param_add">
        <label>Categoria<select class="form-select" name="tipo" required><?php foreach ($typeLabels as $key => $label): ?><option value="<?= h($key) ?>"><?= h($label) ?></option><?php endforeach; ?></select></label>
        <label class="mt-3">Novo valor<input class="form-control" name="valor" maxlength="150" required placeholder="Ex.: PASTO NOVO"></label>
        <button class="btn btn-primary mt-3">Adicionar</button>
    </form></div>
    <?php foreach ($typeLabels as $type => $label): ?><section class="col-lg-7"><div class="panel"><div class="panel-heading"><div><p class="eyebrow">OPÇÕES</p><h2><?= h($label) ?></h2></div><span class="result-count"><?= count($groups[$type] ?? []) ?></span></div>
        <div class="option-list"><?php foreach ($groups[$type] ?? [] as $parameter): ?><div class="option-row"><span><?= h($parameter['valor']) ?></span><form method="post" data-confirm="Remover esta opção? Registros já cadastrados não serão alterados."><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="param_delete"><input type="hidden" name="id" value="<?= (int)$parameter['id'] ?>"><button class="btn btn-sm btn-outline-danger">Remover</button></form></div><?php endforeach; ?></div>
    </div></section><?php endforeach; ?>
</div>
