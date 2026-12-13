<?php $lot = $data['lot']; $editing = !empty($lot['id']); ?>
<section class="page-heading"><div><p class="eyebrow">CADASTRO DE LOTES</p><h1><?= $editing ? 'Editar lote' : 'Cadastrar lote' ?></h1><p class="muted">Localização, quantidade e dados de pesagem do grupo.</p></div><a class="btn btn-light" href="index.php?page=lots">← Voltar aos lotes</a></section>
<form method="post" class="panel form-panel">
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="lot_save"><input type="hidden" name="id" value="<?= (int)($lot['id'] ?? 0) ?>">
    <div class="form-section"><h2>Identificação do lote</h2><div class="form-grid">
        <label>Nome / identificação <span class="required">*</span><input class="form-control" name="nome_lote" required maxlength="100" value="<?= h($lot['nome_lote'] ?? '') ?>"></label>
        <label>Gênero<select class="form-select" name="genero"><option value="">Selecione</option><?php foreach (option_values('genero_lote') as $value): ?><option <?= ($lot['genero'] ?? '') === $value ? 'selected' : '' ?>><?= h($value) ?></option><?php endforeach; ?></select></label>
        <label>Pasto / status<select class="form-select" name="status"><option value="">Selecione</option><?php foreach (option_values('status_lote') as $value): ?><option <?= ($lot['status'] ?? '') === $value ? 'selected' : '' ?>><?= h($value) ?></option><?php endforeach; ?></select></label>
        <label>Data de entrada<input class="form-control" type="date" name="entrada" value="<?= h($lot['entrada'] ?? '') ?>"></label>
        <label>Quantidade de cabeças<input class="form-control" type="number" min="0" name="quantidade" id="lot-count" value="<?= (int)($lot['quantidade'] ?? 0) ?>"></label>
        <label class="check-label"><input type="checkbox" name="calcular_quantidade" value="1"> Atualizar pela quantidade de animais ativos vinculados ao salvar</label>
    </div></div>
    <div class="form-section"><h2>Pesagem e sanidade</h2><div class="form-grid">
        <label>Peso total (kg)<input class="form-control" type="number" min="0" step="0.01" name="peso_total" id="lot-weight" value="<?= h($lot['peso_total'] ?? '') ?>"></label>
        <label>Peso médio calculado (kg)<input class="form-control" id="lot-average" value="<?= isset($lot['peso_medio']) ? number_format((float)$lot['peso_medio'], 2, ',', '.') : '' ?>" readonly></label>
        <label>Última pesagem<input class="form-control" type="date" name="ultima_pesagem" value="<?= h($lot['ultima_pesagem'] ?? '') ?>"></label>
        <label>Última vacina<input class="form-control" type="date" name="ultima_vacina" value="<?= h($lot['ultima_vacina'] ?? '') ?>"></label>
    </div></div>
    <div class="form-section"><label>Observações<textarea class="form-control" name="observacoes" rows="3"><?= h($lot['observacoes'] ?? '') ?></textarea></label></div>
    <div class="form-actions"><button class="btn btn-primary">Salvar lote</button><button class="btn btn-light" type="button" data-clear-form>Limpar</button><a href="index.php?page=lots" class="btn btn-light">Cancelar</a><?php if ($editing): ?><button class="btn btn-outline-danger ms-auto" type="submit" form="delete-lot" data-confirm="Excluir este lote? Os animais permanecerão cadastrados sem lote.">Excluir lote</button><?php endif; ?></div>
</form>
<?php if ($editing): ?><form id="delete-lot" method="post"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><input type="hidden" name="action" value="lot_delete"><input type="hidden" name="id" value="<?= (int)$lot['id'] ?>"></form><?php endif; ?>
<?php if ($editing): ?><section class="panel mt-4"><div class="panel-heading"><div><p class="eyebrow">COMPOSIÇÃO</p><h2>Animais vinculados (<?= count($data['animals']) ?>)</h2></div><a class="text-link" href="index.php?page=animal_form&lote_id=<?= (int)$lot['id'] ?>">Adicionar animal →</a></div>
    <div class="table-responsive"><table class="table data-table"><thead><tr><th>Número</th><th>Gênero</th><th>Cor / raça</th><th>Status</th></tr></thead><tbody><?php foreach ($data['animals'] as $animal): ?><tr><td><a href="index.php?page=animal_form&id=<?= (int)$animal['id'] ?>"><?= h($animal['numero']) ?></a></td><td><?= h($animal['genero']) ?></td><td><?= h($animal['cor_raca'] ?: '—') ?></td><td><?= h($animal['status']) ?></td></tr><?php endforeach; ?></tbody></table></div>
    <?php if (!$data['animals']): ?><p class="empty-state">Nenhum animal está vinculado a este lote.</p><?php endif; ?></section><?php endif; ?>
