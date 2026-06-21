<?php
$errors = flash('errors') ?? [];
$old = flash('old') ?? ($product ?? []);
$editing = $product !== null;
?>
<div class="form-page">
    <div class="form-intro"><a class="back-link" href="<?= url('/products') ?>">← Voltar aos produtos</a><p>Defina preço, fiscalidade e disponibilidade. Estes dados alimentam o cálculo da fatura.</p></div>
    <form class="panel form-panel" method="post" action="<?= $editing ? url('/products/' . $product['id']) : url('/products') ?>">
        <?= csrf_field() ?><?= $editing ? method_field('PUT') : '' ?>
        <div class="form-section-heading"><span>01</span><div><h3>Produto</h3><p>Identificação comercial.</p></div></div>
        <div class="form-grid two">
            <label class="field"><span>Nome *</span><input name="name" value="<?= e($old['name'] ?? '') ?>" required><small class="field-error"><?= e($errors['name'] ?? '') ?></small></label>
            <label class="field"><span>Código / SKU *</span><input name="sku" value="<?= e($old['sku'] ?? '') ?>" placeholder="GV-001" required><small class="field-error"><?= e($errors['sku'] ?? '') ?></small></label>
            <label class="field field-full"><span>Descrição</span><textarea name="description" rows="3" placeholder="Descrição breve do artigo ou serviço"><?= e($old['description'] ?? '') ?></textarea></label>
        </div>
        <div class="form-section-heading"><span>02</span><div><h3>Preço e inventário</h3><p>Valores usados no momento da emissão.</p></div></div>
        <div class="form-grid three">
            <label class="field"><span>Preço (Kz) *</span><input type="number" min="0" step="0.01" name="price" value="<?= e($old['price'] ?? '0') ?>" required><small class="field-error"><?= e($errors['price'] ?? '') ?></small></label>
            <label class="field"><span>Stock *</span><input type="number" min="0" step="0.01" name="stock" value="<?= e($old['stock'] ?? '0') ?>" required><small class="field-error"><?= e($errors['stock'] ?? '') ?></small></label>
            <label class="field"><span>Taxa de IVA (%) *</span><input type="number" min="0" max="100" step="0.01" name="tax_rate" value="<?= e($old['tax_rate'] ?? '14') ?>" required><small class="field-error"><?= e($errors['tax_rate'] ?? '') ?></small></label>
        </div>
        <label class="toggle-field"><input type="checkbox" name="active" value="1" <?= (int) ($old['active'] ?? 1) === 1 ? 'checked' : '' ?>><span></span><div><strong>Produto ativo</strong><small>Disponível para seleção em novas vendas</small></div></label>
        <div class="form-actions"><a class="button button-ghost" href="<?= url('/products') ?>">Cancelar</a><button class="button button-primary" type="submit"><?= $editing ? 'Guardar alterações' : 'Criar produto' ?> <span>→</span></button></div>
    </form>
</div>

