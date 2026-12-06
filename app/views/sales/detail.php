<div class="page-heading">
    <div><div class="eyebrow">TRANSACTION</div><h1>Sale #<?= (int) $sale['id'] ?></h1><p>Recorded <?= e(date('F j, Y \a\t g:i A', strtotime($sale['created_at']))) ?> by <?= e($sale['cashier'] ?? '—') ?></p></div>
    <a class="btn btn-outline-secondary" href="<?= e(url('sales')) ?>"><i class="bi bi-arrow-left me-2"></i>Back to sales</a>
</div>
<section class="panel">
    <div class="panel-heading"><div><h2>Items sold</h2><p><?= count($sale['items']) ?> line items</p></div></div>
    <div class="table-responsive"><table class="table align-middle data-table"><thead><tr><th>Product</th><th>SKU</th><th>Unit price</th><th>Quantity</th><th class="text-end">Line total</th></tr></thead><tbody>
        <?php foreach ($sale['items'] as $item): ?><tr><td class="fw-semibold"><?= e($item['product_name']) ?></td><td class="text-muted"><?= e($item['sku']) ?></td><td><?= money($item['unit_price']) ?></td><td><?= (int) $item['quantity'] ?></td><td class="text-end"><?= money($item['line_total']) ?></td></tr><?php endforeach; ?>
    </tbody><tfoot><tr><th colspan="4" class="text-end">Subtotal</th><th class="text-end"><?= money($sale['subtotal']) ?></th></tr><tr><th colspan="4" class="text-end">Total</th><th class="text-end fs-5"><?= money($sale['total']) ?></th></tr></tfoot></table></div>
</section>
