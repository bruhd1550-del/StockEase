<div class="reports-page">
    <div class="page-heading reports-heading">
        <div>
            <div class="eyebrow">INSIGHTS</div>
            <h1>Reports</h1>
            <p>Sales performance and inventory levels based on live records.</p>
        </div>
    </div>

    <nav class="report-tabs reports-tabs" aria-label="Report navigation">
        <a class="<?= $period === 'daily' ? 'active' : '' ?>" href="<?= e(url('reports?period=daily')) ?>"><i class="bi bi-calendar-day"></i>Daily sales</a>
        <a class="<?= $period === 'monthly' ? 'active' : '' ?>" href="<?= e(url('reports?period=monthly')) ?>"><i class="bi bi-calendar-month"></i>Monthly sales</a>
        <a href="#inventory-report"><i class="bi bi-boxes"></i>Product inventory</a>
        <a href="#low-stock-report"><i class="bi bi-exclamation-triangle"></i>Low stock</a>
    </nav>

    <section class="reports-summary-section" aria-label="Sales summary">
        <div class="reports-summary-grid reports-sales-summary">
            <article class="report-stat reports-stat-card">
                <span class="metric-icon gold"><i class="bi bi-currency-dollar"></i></span>
                <div>
                    <small><?= $period === 'daily' ? 'Sales today' : 'Sales this month' ?></small>
                    <strong><?= money($reportData['sales']['total']) ?></strong>
                </div>
            </article>
            <article class="report-stat reports-stat-card">
                <span class="metric-icon blue"><i class="bi bi-receipt"></i></span>
                <div>
                    <small><?= $period === 'daily' ? 'Transactions today' : 'Transactions this month' ?></small>
                    <strong><?= number_format((int) $reportData['sales']['count']) ?></strong>
                </div>
            </article>
        </div>

        <div class="reports-summary-grid reports-inventory-summary">
            <article class="report-stat reports-stat-card">
                <span class="metric-icon blue"><i class="bi bi-boxes"></i></span>
                <div>
                    <small>Units in stock</small>
                    <strong><?= number_format((int) $reportData['inventory_summary']['units']) ?></strong>
                </div>
            </article>
            <article class="report-stat reports-stat-card">
                <span class="metric-icon green"><i class="bi bi-wallet2"></i></span>
                <div>
                    <small>Inventory cost value</small>
                    <strong><?= money($reportData['inventory_summary']['cost_value']) ?></strong>
                </div>
            </article>
            <article class="report-stat reports-stat-card">
                <span class="metric-icon purple"><i class="bi bi-graph-up-arrow"></i></span>
                <div>
                    <small>Potential retail value</small>
                    <strong><?= money($reportData['inventory_summary']['retail_value']) ?></strong>
                </div>
            </article>
        </div>
    </section>

    <section class="panel reports-panel mb-3">
        <div class="panel-heading reports-panel-heading">
            <div>
                <h2>Last 7 days</h2>
                <p>Daily sales totals</p>
            </div>
            <?php if ($reportData['sales_days']): ?><span class="reports-count-badge"><?= count($reportData['sales_days']) ?> dates</span><?php endif; ?>
        </div>
        <?php if (!$reportData['sales_days']): ?>
            <div class="empty-state reports-empty-state compact">
                <i class="bi bi-bar-chart"></i>
                <strong>No sales in the last 7 days</strong>
                <span>Completed sales will be reported here.</span>
            </div>
        <?php else: ?>
            <div class="reports-table-wrap table-responsive">
                <table class="table align-middle data-table mb-0">
                    <thead><tr><th>Date</th><th>Transactions</th><th class="text-end">Total sales</th></tr></thead>
                    <tbody>
                    <?php foreach ($reportData['sales_days'] as $day): ?>
                        <tr>
                            <td><span class="report-date"><?= e(date('D, M j, Y', strtotime($day['label']))) ?></span></td>
                            <td><span class="report-number"><?= (int) $day['count'] ?></span></td>
                            <td class="text-end"><strong class="report-revenue"><?= money($day['total']) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="panel reports-panel mb-3" id="inventory-report">
        <div class="panel-heading reports-panel-heading">
            <div>
                <h2>Product inventory</h2>
                <p>Current on-hand quantity and stock valuation inputs</p>
            </div>
            <span class="reports-count-badge"><?= count($reportData['inventory']) ?> <?= count($reportData['inventory']) === 1 ? 'product' : 'products' ?></span>
        </div>
        <?php if (!$reportData['inventory']): ?>
            <div class="empty-state reports-empty-state compact">
                <i class="bi bi-box-seam"></i>
                <strong>No products</strong>
                <span>Add products to populate the inventory report.</span>
            </div>
        <?php else: ?>
            <div class="reports-table-wrap table-responsive">
                <table class="table align-middle data-table mb-0">
                    <thead><tr><th>Product</th><th>SKU</th><th>Category</th><th>On hand</th><th>Min stock</th><th>Unit cost</th><th class="text-end">Inventory cost</th></tr></thead>
                    <tbody>
                    <?php foreach ($reportData['inventory'] as $product): ?>
                        <?php $stock = (int) $product['stock_quantity']; $minimum = (int) $product['minimum_stock']; ?>
                        <tr>
                            <td><div class="report-product-cell"><span class="report-product-icon"><i class="bi bi-box-seam"></i></span><strong><?= e($product['name']) ?></strong></div></td>
                            <td><span class="report-sku"><?= e($product['sku']) ?></span></td>
                            <td><?= e($product['category_name'] ?? '—') ?></td>
                            <td><span class="report-stock <?= $stock <= $minimum ? 'low' : '' ?>"><?= $stock ?></span></td>
                            <td><span class="report-min-stock"><?= $minimum ?></span></td>
                            <td><?= money($product['purchase_price']) ?></td>
                            <td class="text-end"><strong class="report-revenue"><?= money($stock * (float) $product['purchase_price']) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="panel reports-panel" id="low-stock-report">
        <div class="panel-heading reports-panel-heading">
            <div>
                <h2>Low-stock report</h2>
                <p>Products at or below minimum stock levels</p>
            </div>
            <span class="reports-alert-badge"><?= count($reportData['low_stock']) ?> <?= count($reportData['low_stock']) === 1 ? 'alert' : 'alerts' ?></span>
        </div>
        <?php if (!$reportData['low_stock']): ?>
            <div class="empty-state reports-empty-state compact">
                <i class="bi bi-check2-circle"></i>
                <strong>No low-stock products</strong>
                <span>All inventory is above minimum levels.</span>
            </div>
        <?php else: ?>
            <div class="reports-table-wrap table-responsive">
                <table class="table align-middle data-table mb-0">
                    <thead><tr><th>Product</th><th>SKU</th><th>In stock</th><th>Minimum</th><th>Difference</th></tr></thead>
                    <tbody>
                    <?php foreach ($reportData['low_stock'] as $product): ?>
                        <tr>
                            <td><div class="report-product-cell"><span class="report-product-icon warning"><i class="bi bi-exclamation-triangle"></i></span><strong><?= e($product['name']) ?></strong></div></td>
                            <td><span class="report-sku"><?= e($product['sku']) ?></span></td>
                            <td><strong class="report-stock low"><?= (int) $product['stock_quantity'] ?></strong></td>
                            <td><span class="report-min-stock"><?= (int) $product['minimum_stock'] ?></span></td>
                            <td><span class="report-difference"><?= max(0, (int) $product['minimum_stock'] - (int) $product['stock_quantity']) ?> below</span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
