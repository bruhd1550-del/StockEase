<div class="page-heading">
    <div><div class="eyebrow">REVENUE</div><h1>Sales</h1><p>Review completed transactions and record new sales.</p></div>
    <a class="btn btn-primary" href="<?= e(url('sales/create')) ?>"><i class="bi bi-plus-lg me-2"></i>New sale</a>
</div>
<section class="panel">
    <div class="panel-heading"><div><h2>Transactions</h2><p>Most recent 200 sales</p></div></div>
    <?php if (!$sales): ?><div class="empty-state"><i class="bi bi-receipt"></i><strong>No sales yet</strong><span>Create your first sale to see it here.</span></div><?php else: ?>
    <div class="table-responsive"><table class="table align-middle data-table"><thead><tr><th>Sale ID</th><th>Date</th><th>Items</th><th>Recorded by</th><th class="text-end">Total</th><th></th></tr></thead><tbody>
        <?php foreach ($sales as $sale): ?><tr><td><a class="table-primary" href="<?= e(url('sales/detail?id=' . $sale['id'])) ?>">#<?= (int) $sale['id'] ?></a></td><td><?= e(date('M j, Y · g:i A', strtotime($sale['created_at']))) ?></td><td><?= (int) $sale['item_count'] ?> line items</td><td><?= e($sale['cashier'] ?? '—') ?></td><td class="text-end fw-semibold"><?= money($sale['total']) ?></td><td class="text-end"><a class="btn btn-sm btn-light" href="<?= e(url('sales/detail?id=' . $sale['id'])) ?>">Details</a></td></tr><?php endforeach; ?>
    </tbody></table></div><?php endif; ?>
</section>
