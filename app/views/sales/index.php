<div class="sales-page">
    <div class="page-heading sales-heading">
        <div>
            <div class="eyebrow">REVENUE</div>
            <h1>Sales</h1>
            <p>Review completed transactions and record new sales.</p>
        </div>
        <a class="btn btn-primary sales-primary-action" href="<?= e(url('sales/create')) ?>">
            <i class="bi bi-plus-lg"></i><span>New sale</span>
        </a>
    </div>

    <section class="panel sales-panel">
        <div class="panel-heading sales-panel-heading">
            <div>
                <h2>Transactions</h2>
                <p>Most recent 200 sales</p>
            </div>
            <?php if ($sales): ?><span class="sales-history-count"><?= count($sales) ?> <?= count($sales) === 1 ? 'sale' : 'sales' ?></span><?php endif; ?>
        </div>

        <?php if (!$sales): ?>
            <div class="empty-state sales-empty-state">
                <i class="bi bi-receipt"></i>
                <strong>No sales yet</strong>
                <span>Create your first sale to see it here.</span>
                <a class="btn btn-primary sales-empty-action" href="<?= e(url('sales/create')) ?>"><i class="bi bi-plus-lg"></i>New sale</a>
            </div>
        <?php else: ?>
            <div class="sales-table-wrap table-responsive">
                <table class="table align-middle data-table mb-0">
                    <thead>
                        <tr>
                            <th>Sale ID</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Recorded by</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($sales as $sale): ?>
                        <tr>
                            <td><a class="sales-id" href="<?= e(url('sales/detail?id=' . $sale['id'])) ?>">#<?= (int) $sale['id'] ?></a></td>
                            <td><span class="sales-date"><?= e(date('M j, Y', strtotime($sale['created_at']))) ?><small><?= e(date('g:i A', strtotime($sale['created_at']))) ?></small></span></td>
                            <td><span class="sales-line-count"><?= (int) $sale['item_count'] ?> <small><?= (int) $sale['item_count'] === 1 ? 'line item' : 'line items' ?></small></span></td>
                            <td><span class="sales-cashier"><?= e($sale['cashier'] ?? '—') ?></span></td>
                            <td class="text-end"><strong class="sales-total"><?= money($sale['total']) ?></strong></td>
                            <td class="text-end">
                                <a class="btn btn-sm action-btn sales-details-action" title="View sale details" aria-label="View sale #<?= (int) $sale['id'] ?>" href="<?= e(url('sales/detail?id=' . $sale['id'])) ?>">
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
