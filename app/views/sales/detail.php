<div class="sales-page sales-detail-page">
    <div class="page-heading sales-heading">
        <div>
            <div class="eyebrow">TRANSACTION</div>
            <h1>Sale #<?= (int) $sale['id'] ?></h1>
            <p>Recorded <?= e(date('F j, Y \a\t g:i A', strtotime($sale['created_at']))) ?> by <?= e($sale['cashier'] ?? '—') ?></p>
        </div>
        <a class="btn sales-back-button" href="<?= e(url('sales')) ?>">
            <i class="bi bi-arrow-left"></i><span>Back to sales</span>
        </a>
    </div>

    <section class="panel sales-panel sales-detail-panel">
        <div class="panel-heading sales-panel-heading">
            <div>
                <h2>Items sold</h2>
                <p><?= count($sale['items']) ?> <?= count($sale['items']) === 1 ? 'line item' : 'line items' ?></p>
            </div>
            <span class="sales-detail-status"><i class="bi bi-check-circle"></i>Completed</span>
        </div>

        <div class="sales-detail-table-wrap table-responsive">
            <table class="table align-middle data-table mb-0">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Unit price</th>
                        <th>Quantity</th>
                        <th class="text-end">Line total</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($sale['items'] as $item): ?>
                    <tr>
                        <td><div class="sale-detail-product"><span class="sale-detail-icon"><i class="bi bi-box-seam"></i></span><strong><?= e($item['product_name']) ?></strong></div></td>
                        <td><span class="sale-sku"><?= e($item['sku']) ?></span></td>
                        <td><?= money($item['unit_price']) ?></td>
                        <td><span class="sale-detail-quantity"><?= (int) $item['quantity'] ?></span></td>
                        <td class="text-end"><strong class="sales-line-total"><?= money($item['line_total']) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Subtotal</th>
                        <th class="text-end sales-subtotal"><?= money($sale['subtotal']) ?></th>
                    </tr>
                    <tr>
                        <th colspan="4" class="text-end">Total</th>
                        <th class="text-end sales-grand-total"><?= money($sale['total']) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
</div>
