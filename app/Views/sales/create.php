<?php
$errors = flash('errors') ?? [];
$old = flash('old') ?? [];
$oldProductIds = is_array($old['product_id'] ?? null) ? $old['product_id'] : [''];
$oldQuantities = is_array($old['quantity'] ?? null) ? $old['quantity'] : [1];
$oldDiscounts = is_array($old['discount_percent'] ?? null) ? $old['discount_percent'] : [0];
$productOptions = static function (mixed $selected = '') use ($products): void {
    echo '<option value="">Selecione um produto</option>';
    foreach ($products as $product) {
        $isSelected = (string) $selected === (string) $product['id'] ? ' selected' : '';
        echo '<option value="' . e($product['id']) . '" data-price="' . e($product['price']) . '" data-tax="' . e($product['tax_rate']) . '" data-stock="' . e($product['stock']) . '"' . $isSelected . '>' . e($product['name'] . ' · ' . $product['sku']) . '</option>';
    }
};
?>
<div class="sale-header">
    <div><a class="back-link" href="<?= url('/sales') ?>">← Voltar às vendas</a><p>Monte a venda; o total e os impostos serão calculados em tempo real.</p></div>
    <span class="draft-pill"><i></i> Novo documento</span>
</div>

<?php if (isset($errors['sale'])): ?><div class="alert alert-error"><span>!</span><?= e($errors['sale']) ?></div><?php endif; ?>

<?php if (!$clients || !$products): ?>
<div class="setup-warning"><span>⚡</span><div><h3>Prepare a base antes de vender</h3><p>É necessário ter pelo menos um cliente e um produto ativo.</p></div><div><?php if (!$clients): ?><a class="button button-ghost" href="<?= url('/clients/create') ?>">Criar cliente</a><?php endif; ?> <?php if (!$products && \App\Core\Auth::isAdmin()): ?><a class="button button-primary" href="<?= url('/products/create') ?>">Criar produto</a><?php endif; ?></div></div>
<?php else: ?>
<form method="post" action="<?= url('/sales') ?>" data-sale-builder>
    <?= csrf_field() ?>
    <div class="sale-layout">
        <div class="sale-main">
            <section class="panel sale-section">
                <div class="form-section-heading"><span>01</span><div><h3>Cliente</h3><p>Destinatário fiscal do documento.</p></div></div>
                <label class="field"><span>Selecionar cliente *</span><select name="client_id" required><option value="">Escolha o cliente</option><?php foreach ($clients as $client): ?><option value="<?= e($client['id']) ?>" <?= (string) ($old['client_id'] ?? '') === (string) $client['id'] ? 'selected' : '' ?>><?= e($client['name'] . ($client['nif'] ? ' · NIF ' . $client['nif'] : '')) ?></option><?php endforeach; ?></select></label>
            </section>

            <section class="panel sale-section">
                <div class="form-section-heading items-heading"><span>02</span><div><h3>Itens da venda</h3><p>Produtos, quantidades e descontos.</p></div><button class="button button-small button-ghost" type="button" data-add-item>＋ Adicionar linha</button></div>
                <div class="sale-items" data-sale-items>
                    <?php foreach ($oldProductIds as $index => $oldProductId): ?>
                    <div class="sale-item" data-sale-item>
                        <div class="item-number"><?= $index + 1 ?></div>
                        <label class="field item-product"><span>Produto</span><select name="product_id[]" required><?php $productOptions($oldProductId); ?></select><small data-stock-label>Selecione para ver o stock</small></label>
                        <label class="field"><span>Qtd.</span><input type="number" name="quantity[]" value="<?= e($oldQuantities[$index] ?? 1) ?>" min="0.01" step="0.01" required></label>
                        <label class="field"><span>Desconto %</span><input type="number" name="discount_percent[]" value="<?= e($oldDiscounts[$index] ?? 0) ?>" min="0" max="100" step="0.01"></label>
                        <div class="item-total"><span>Total</span><strong data-line-total>0,00 Kz</strong><small data-line-meta>IVA incluído</small></div>
                        <button class="remove-item" type="button" data-remove-item aria-label="Remover linha">×</button>
                    </div>
                    <?php endforeach; ?>
                </div>
                <template data-item-template>
                    <div class="sale-item" data-sale-item>
                        <div class="item-number">1</div>
                        <label class="field item-product"><span>Produto</span><select name="product_id[]" required><?php $productOptions(); ?></select><small data-stock-label>Selecione para ver o stock</small></label>
                        <label class="field"><span>Qtd.</span><input type="number" name="quantity[]" value="1" min="0.01" step="0.01" required></label>
                        <label class="field"><span>Desconto %</span><input type="number" name="discount_percent[]" value="0" min="0" max="100" step="0.01"></label>
                        <div class="item-total"><span>Total</span><strong data-line-total>0,00 Kz</strong><small data-line-meta>IVA incluído</small></div>
                        <button class="remove-item" type="button" data-remove-item aria-label="Remover linha">×</button>
                    </div>
                </template>
            </section>

            <section class="panel sale-section">
                <div class="form-section-heading"><span>03</span><div><h3>Observações</h3><p>Informação opcional visível na fatura.</p></div></div>
                <label class="field"><textarea name="notes" rows="3" maxlength="500" placeholder="Condições de pagamento, referência ou nota ao cliente..."><?= e($old['notes'] ?? '') ?></textarea></label>
            </section>
        </div>

        <aside class="panel sale-summary">
            <p class="eyebrow">Resumo</p><h3>Total da venda</h3>
            <div class="summary-lines"><div><span>Subtotal</span><strong data-subtotal>0,00 Kz</strong></div><div><span>Descontos</span><strong data-discount>− 0,00 Kz</strong></div><div><span>IVA</span><strong data-tax>0,00 Kz</strong></div></div>
            <div class="summary-total"><span>Total a pagar</span><strong data-grand-total>0,00 Kz</strong></div>
            <p class="summary-note"><span>✓</span> Preços e stock são validados novamente ao emitir.</p>
            <button class="button button-primary button-large button-block" type="submit">Emitir fatura <span>→</span></button>
            <a class="cancel-link" href="<?= url('/sales') ?>">Cancelar documento</a>
        </aside>
    </div>
</form>
<?php endif; ?>

