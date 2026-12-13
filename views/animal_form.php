<?php $animal = $data['animal']; $editing = !empty($animal['id']); ?>
<section class="page-heading">
    <div><p class="eyebrow">CADASTRO DE ANIMAIS</p><h1><?= $editing ? 'Editar animal' : 'Cadastrar animal' ?></h1><p class="muted">Identificação, origem e informações de manejo.</p></div>
    <a class="btn btn-light" href="index.php?page=animals">← Voltar à pesquisa</a>
</section>
<form method="post" class="panel form-panel">
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="animal_save"><input type="hidden" name="id" value="<?= (int)($animal['id'] ?? 0) ?>">
    <div class="form-section"><h2>Identificação</h2><div class="form-grid">
        <label>Número / brinco <span class="required">*</span><input class="form-control" name="numero" required maxlength="20" value="<?= h($animal['numero'] ?? '') ?>" placeholder="Ex.: 001"></label>
        <label>Lote<select class="form-select" name="lote_id"><option value="">Sem lote</option><?php foreach ($data['lots'] as $lot): ?><option value="<?= (int)$lot['id'] ?>" <?= (string)($animal['lote_id'] ?? '') === (string)$lot['id'] ? 'selected' : '' ?>><?= h($lot['nome_lote']) ?></option><?php endforeach; ?></select></label>
        <label>Gênero <span class="required">*</span><select class="form-select" name="genero" id="animal-gender" required><?php foreach (option_values('genero_animal') as $value): ?><option <?= ($animal['genero'] ?? '') === $value ? 'selected' : '' ?>><?= h($value) ?></option><?php endforeach; ?></select></label>
        <label>Cor / raça<input class="form-control" name="cor_raca" list="race-options" value="<?= h($animal['cor_raca'] ?? '') ?>"><datalist id="race-options"><?php foreach ($data['races'] as $v): ?><option value="<?= h($v) ?>"><?php endforeach; ?></datalist></label>
        <label>Marca<select class="form-select" name="marca"><option value="">Selecione</option><?php foreach (option_values('marca') as $value): ?><option <?= ($animal['marca'] ?? '') === $value ? 'selected' : '' ?>><?= h($value) ?></option><?php endforeach; ?></select></label>
        <label>Status<select class="form-select" name="status"><?php foreach (option_values('status_animal') as $value): ?><option <?= ($animal['status'] ?? 'VIVO') === $value ? 'selected' : '' ?>><?= h($value) ?></option><?php endforeach; ?></select></label>
    </div></div>
    <div class="form-section"><h2>Datas e origem</h2><div class="form-grid">
        <label>Nascimento<input class="form-control" type="date" name="nascimento" id="animal-birth" value="<?= h($animal['nascimento'] ?? '') ?>"></label>
        <label>Faixa de idade<select class="form-select" name="faixa_idade" id="animal-age"></select><small class="form-text">Calculada pela data de nascimento, quando informada.</small></label>
        <label>Entrada na fazenda<input class="form-control" type="date" name="entrada" value="<?= h($animal['entrada'] ?? '') ?>"></label>
        <label>Origem<input class="form-control" name="origem" list="origin-options" maxlength="150" value="<?= h($animal['origem'] ?? '') ?>"><datalist id="origin-options"><?php foreach ($data['origins'] as $v): ?><option value="<?= h($v) ?>"><?php endforeach; ?></datalist></label>
    </div></div>
    <div class="form-section"><label>Observações<textarea class="form-control" name="observacoes" rows="3"><?= h($animal['observacoes'] ?? '') ?></textarea></label></div>
    <div class="form-actions"><button class="btn btn-primary">Salvar animal</button><button class="btn btn-light" type="button" data-clear-form>Limpar</button><a href="index.php?page=animals" class="btn btn-light">Cancelar</a>
        <?php if ($editing): ?><button class="btn btn-outline-danger ms-auto" type="submit" form="delete-animal" data-confirm="Excluir definitivamente este animal?">Excluir animal</button><?php endif; ?>
    </div>
</form>
<?php if ($editing): ?><form id="delete-animal" method="post"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="animal_delete"><input type="hidden" name="id" value="<?= (int)$animal['id'] ?>"></form><?php endif; ?>
<script type="application/json" id="age-options"><?= json_encode(['MACHO' => ['0 A 12 MESES','13 A 24 MESES','25 A 36 MESES','ACIMA DE 36 MESES'], 'FEMEA' => ['0 A 2 MESES','3 A 8 MESES','9 A 12 MESES','13 A 24 MESES','25 A 36 MESES','ACIMA DE 36 MESES']], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>
<script type="application/json" id="animal-initial-age"><?= json_encode($animal['faixa_idade'] ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>
