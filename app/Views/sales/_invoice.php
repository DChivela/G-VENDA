<article class="invoice-document">
    <header class="invoice-top">
        <div class="invoice-brand"><span class="brand-mark">G</span><div><strong><?= e(config('company.name')) ?></strong><small><?= e(config('tagline')) ?></small></div></div>
        <div class="invoice-title"><span>Documento de venda</span><h2>FATURA</h2><strong><?= e($sale['invoice_number']) ?></strong></div>
    </header>
    <div class="invoice-parties">
        <section><p class="invoice-label">De</p><h3><?= e(config('company.name')) ?></h3><p>NIF: <?= e(config('company.nif')) ?><br><?= e(config('company.address')) ?><br><?= e(config('company.phone')) ?> · <?= e(config('company.email')) ?></p></section>
        <section><p class="invoice-label">Faturar a</p><h3><?= e($sale['client_name']) ?></h3><p>NIF: <?= e($sale['client_nif'] ?: 'Consumidor final') ?><br><?= e($sale['client_address'] ?: 'Endereço não indicado') ?><br><?= e($sale['client_phone'] ?: $sale['client_email'] ?: 'Contacto não indicado') ?></p></section>
        <section class="invoice-meta"><div><span>Data de emissão</span><strong><?= e(date('d/m/Y', strtotime($sale['issued_at']))) ?></strong></div><div><span>Hora</span><strong><?= e(date('H:i', strtotime($sale['issued_at']))) ?></strong></div><div><span>Operador</span><strong><?= e($sale['user_name']) ?></strong></div><div><span>Estado</span><strong class="issued-dot">● Emitida</strong></div></section>
    </div>
    <div class="invoice-table-wrap"><table class="invoice-table"><thead><tr><th>#</th><th>Descrição</th><th class="text-right">Qtd.</th><th class="text-right">Preço unit.</th><th class="text-right">Desc.</th><th class="text-right">IVA</th><th class="text-right">Total</th></tr></thead><tbody>
    <?php foreach ($sale['items'] as $index => $item): ?><tr><td><?= $index + 1 ?></td><td><strong><?= e($item['product_name']) ?></strong><small><?= e($item['sku']) ?></small></td><td class="text-right"><?= e(number_format((float) $item['quantity'], 2, ',', '.')) ?></td><td class="text-right"><?= money($item['unit_price']) ?></td><td class="text-right"><?= e(number_format((float) $item['discount_percent'], 2, ',', '.')) ?>%</td><td class="text-right"><?= e(number_format((float) $item['tax_rate'], 2, ',', '.')) ?>%</td><td class="text-right"><strong><?= money($item['line_total']) ?></strong></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <div class="invoice-bottom">
        <div class="invoice-notes"><p class="invoice-label">Observações</p><p><?= nl2br(e($sale['notes'] ?: 'Obrigado pela sua preferência.')) ?></p></div>
        <div class="invoice-totals"><div><span>Subtotal</span><strong><?= money($sale['subtotal']) ?></strong></div><div><span>Descontos</span><strong>− <?= money($sale['discount_amount']) ?></strong></div><div><span>IVA</span><strong><?= money($sale['tax_amount']) ?></strong></div><div class="invoice-grand"><span>Total</span><strong><?= money($sale['total']) ?></strong></div></div>
    </div>
    <footer class="invoice-footer"><span>Processado por G-Venda</span><span>Documento simulado para fins de gestão comercial</span><span>Página 1/1</span></footer>
</article>
