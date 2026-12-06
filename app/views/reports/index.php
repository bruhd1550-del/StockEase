<div class="page-heading">
    <div><div class="eyebrow">INSIGHTS</div><h1>Reports</h1><p>Sales performance and inventory levels based on live records.</p></div>
</div>
<div class="report-tabs">
    <a class="<?= $period === 'daily' ? 'active' : '' ?>" href="<?= e(url('reports?period=daily')) ?>">Daily sales</a>
    <a class="<?= $period === 'monthly' ? 'active' : '' ?>" href="<?= e(url('reports?period=monthly')) ?>">Monthly sales</a>
    <a href="#inventory-report">Product inventory</a>
    <a href="#low-stock-report">Low stock</a>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-6"><section class="report-stat"><span class="metric-icon gold"><i class="bi bi-currency-dollar"></i></span><div><small><?= $period === 'daily' ? 'Sales today' : 'Sales this month' ?></small><strong><?= money($reportData['sales']['total']) ?></strong></div></section></div>
    <div class="col-md-6"><section class="report-stat"><span class="metric-icon blue"><i class="bi bi-receipt"></i></span><div><small><?= $period === 'daily' ? 'Transactions today' : 'Transactions this month' ?></small><strong><?= number_format((int) $reportData['sales']['count']) ?></strong></div></section></div>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-4"><section class="report-stat"><span class="metric-icon blue"><i class="bi bi-boxes"></i></span><div><small>Units in stock</small><strong><?= number_format((int) $reportData['inventory_summary']['units']) ?></strong></div></section></div>
    <div class="col-md-4"><section class="report-stat"><span class="metric-icon green"><i class="bi bi-wallet2"></i></span><div><small>Inventory cost value</small><strong><?= money($reportData['inventory_summary']['cost_value']) ?></strong></div></section></div>
    <div class="col-md-4"><section class="report-stat"><span class="metric-icon purple"><i class="bi bi-graph-up-arrow"></i></span><div><small>Potential retail value</small><strong><?= money($reportData['inventory_summary']['retail_value']) ?></strong></div></section></div>
</div>
<section class="panel mb-3">
    <div class="panel-heading"><div><h2>Last 7 days</h2><p>Daily sales totals</p></div></div>
    <?php if (!$reportData['sales_days']): ?><div class="empty-state compact"><i class="bi bi-bar-chart"></i><strong>No sales in the last 7 days</strong><span>Completed sales will be reported here.</span></div><?php else: ?>
    <div class="table-responsive"><table class="table align-middle data-table"><thead><tr><th>Date</th><th>Transactions</th><th class="text-end">Total sales</th></tr></thead><tbody><?php foreach ($reportData['sales_days'] as $day): ?><tr><td><?= e(date('D, M j, Y', strtotime($day['label']))) ?></td><td><?= (int) $day['count'] ?></td><td class="text-end fw-semibold"><?= money($day['total']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
</section>
<section class="panel mb-3" id="inventory-report">
    <div class="panel-heading"><div><h2>Product inventory</h2><p>Current on-hand quantity and stock valuation inputs</p></div><span class="badge rounded-pill bg-light text-dark"><?= count($reportData['inventory']) ?> products</span></div>
    <?php if (!$reportData['inventory']): ?><div class="empty-state compact"><i class="bi bi-box"></i><strong>No products</strong><span>Add products to populate the inventory report.</span></div><?php else: ?>
    <div class="table-responsive"><table class="table align-middle data-table"><thead><tr><th>Product</th><th>SKU</th><th>Category</th><th>On hand</th><th>Min stock</th><th>Unit cost</th><th>Inventory cost</th></tr></thead><tbody><?php foreach ($reportData['inventory'] as $product): ?><tr><td><?= e($product['name']) ?></td><td><?= e($product['sku']) ?></td><td><?= e($product['category_name'] ?? '—') ?></td><td><?= (int) $product['stock_quantity'] ?></td><td><?= (int) $product['minimum_stock'] ?></td><td><?= money($product['purchase_price']) ?></td><td><?= money((int) $product['stock_quantity'] * (float) $product['purchase_price']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
</section>
<section class="panel" id="low-stock-report">
    <div class="panel-heading"><div><h2>Low-stock report</h2><p>Products at or below minimum stock levels</p></div><span class="badge rounded-pill text-bg-warning-subtle"><?= count($reportData['low_stock']) ?> alerts</span></div>
    <?php if (!$reportData['low_stock']): ?><div class="empty-state compact"><i class="bi bi-check2-circle text-success"></i><strong>No low-stock products</strong><span>All inventory is above minimum levels.</span></div><?php else: ?>
    <div class="table-responsive"><table class="table align-middle data-table"><thead><tr><th>Product</th><th>SKU</th><th>In stock</th><th>Minimum</th><th>Difference</th></tr></thead><tbody><?php foreach ($reportData['low_stock'] as $product): ?><tr><td><?= e($product['name']) ?></td><td><?= e($product['sku']) ?></td><td><strong class="text-warning"><?= (int) $product['stock_quantity'] ?></strong></td><td><?= (int) $product['minimum_stock'] ?></td><td><?= max(0, (int) $product['minimum_stock'] - (int) $product['stock_quantity']) ?> below</td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
</section>
