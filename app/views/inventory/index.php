<div class="page-heading">
    <div><div class="eyebrow">STOCK CONTROL</div><h1>Inventory</h1><p>Record incoming stock and adjustments with a complete audit trail.</p></div>
</div>
<div class="row g-3">
    <div class="col-xl-4">
        <section class="panel">
            <div class="panel-heading"><div><h2>Record movement</h2><p>Stock updates immediately on save</p></div></div>
            <?php if (!$products): ?><div class="empty-state compact"><i class="bi bi-box"></i><strong>No products available</strong><span>Add products before recording stock.</span></div><?php else: ?>
            <form method="post" action="<?= e(url('inventory/record')) ?>" class="vstack gap-3">
                <?= csrf_field() ?>
                <div><label class="form-label">Product <span class="required">*</span></label><select class="form-select" name="product_id" required><option value="">Select a product</option><?php foreach ($products as $product): ?><option value="<?= (int) $product['id'] ?>"><?= e($product['name']) ?> (<?= e($product['sku']) ?> · <?= (int) $product['stock_quantity'] ?> on hand)</option><?php endforeach; ?></select></div>
                <div><label class="form-label">Movement type <span class="required">*</span></label><select class="form-select" name="movement_type" required><option value="stock_in">Stock in</option><option value="adjustment_in">Adjustment — increase</option><option value="adjustment_out">Adjustment — decrease</option></select></div>
                <div><label class="form-label">Quantity <span class="required">*</span></label><input class="form-control" type="number" min="1" step="1" name="quantity" required></div>
                <div><label class="form-label">Reason <span class="required">*</span></label><input class="form-control" name="reason" maxlength="255" placeholder="e.g. Supplier delivery" required></div>
                <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Save movement</button>
            </form><?php endif; ?>
        </section>
    </div>
    <div class="col-xl-8">
        <section class="panel">
            <div class="panel-heading"><div><h2>Movement history</h2><p>Latest 150 stock changes</p></div></div>
            <?php if (!$movements): ?><div class="empty-state"><i class="bi bi-arrow-left-right"></i><strong>No movements yet</strong><span>Stock changes and sales will appear here.</span></div><?php else: ?>
            <div class="table-responsive"><table class="table align-middle data-table"><thead><tr><th>Product</th><th>Type</th><th>Change</th><th>Balance</th><th>Reason</th><th>Date</th></tr></thead><tbody>
            <?php foreach ($movements as $movement): ?><tr><td><strong><?= e($movement['product_name']) ?></strong><small class="d-block text-muted"><?= e($movement['sku']) ?></small></td>
                <td><span class="movement-pill <?= in_array($movement['movement_type'], ['stock_in','adjustment_in'], true) ? 'positive' : 'negative' ?>"><?= e(str_replace('_', ' ', ucfirst($movement['movement_type']))) ?></span></td>
                <td><?= in_array($movement['movement_type'], ['stock_in','adjustment_in'], true) ? '+' : '−' ?><?= (int) $movement['quantity'] ?></td><td><?= (int) $movement['quantity_after'] ?></td><td><?= e($movement['reason']) ?></td><td><?= e(date('M j, g:i A', strtotime($movement['created_at']))) ?></td>
            </tr><?php endforeach; ?>
            </tbody></table></div><?php endif; ?>
        </section>
    </div>
</div>
