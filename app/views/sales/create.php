<div class="page-heading">
    <div><div class="eyebrow">REVENUE</div><h1>New sale</h1><p>Enter quantities for the products included in this transaction.</p></div>
    <a class="btn btn-outline-secondary" href="<?= e(url('sales')) ?>"><i class="bi bi-arrow-left me-2"></i>Back to sales</a>
</div>
<form method="post" action="<?= e(url('sales/create')) ?>" id="saleForm">
    <?= csrf_field() ?>
    <section class="panel">
        <div class="panel-heading"><div><h2>Available products</h2><p>Only items currently in stock are shown</p></div><span class="badge rounded-pill bg-light text-dark"><?= count($products) ?> available</span></div>
        <?php if (!$products): ?><div class="empty-state"><i class="bi bi-box"></i><strong>No products in stock</strong><span>Stock in products before making a sale.</span></div><?php else: ?>
        <div class="table-responsive"><table class="table align-middle data-table"><thead><tr><th>Product</th><th>SKU</th><th>Unit price</th><th>Available</th><th style="width:160px">Quantity</th><th class="text-end">Line total</th></tr></thead><tbody>
            <?php foreach ($products as $product): ?><tr class="sale-row" data-price="<?= e($product['selling_price']) ?>"><td><strong><?= e($product['name']) ?></strong></td><td class="text-muted"><?= e($product['sku']) ?></td><td><?= money($product['selling_price']) ?></td><td><?= (int) $product['stock_quantity'] ?></td><td><input class="form-control qty-input" type="number" name="qty[<?= (int) $product['id'] ?>]" min="0" max="<?= (int) $product['stock_quantity'] ?>" step="1" value="0" aria-label="Quantity for <?= e($product['name']) ?>"></td><td class="text-end line-total">$0.00</td></tr><?php endforeach; ?>
        </tbody></table></div>
        <div class="sale-total-bar"><span>Sale total</span><strong id="saleTotal">$0.00</strong></div>
        <div class="form-actions"><a class="btn btn-light" href="<?= e(url('sales')) ?>">Cancel</a><button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i>Complete sale</button></div>
        <?php endif; ?>
    </section>
</form>
