<div class="dashboard-page">
    <div class="page-heading dashboard-heading">
        <div>
            <div class="eyebrow">BUSINESS OVERVIEW</div>
            <h1>Good <?= e((int) date('G') < 12 ? 'morning' : ((int) date('G') < 18 ? 'afternoon' : 'evening')) ?>, <?= e(explode(' ', $_SESSION['user']['name'])[0]) ?></h1>
            <p>Here’s what’s happening with your store today.</p>
        </div>
        <a class="btn btn-primary dashboard-primary-action" href="<?= e(url('sales/create')) ?>">
            <i class="bi bi-plus-lg"></i><span>Record a sale</span>
        </a>
    </div>

    <div class="dashboard-metrics">
        <article class="metric-card dashboard-metric">
            <div class="metric-card-head"><span class="metric-icon blue"><i class="bi bi-box-seam"></i></span><span class="metric-trend">Catalog</span></div>
            <div class="metric-value"><?= number_format($summary['products']) ?></div>
            <div class="metric-label">Total products</div>
        </article>
        <article class="metric-card dashboard-metric">
            <div class="metric-card-head"><span class="metric-icon purple"><i class="bi bi-tags"></i></span><span class="metric-trend">Groups</span></div>
            <div class="metric-value"><?= number_format($summary['categories']) ?></div>
            <div class="metric-label">Categories</div>
        </article>
        <article class="metric-card dashboard-metric">
            <div class="metric-card-head"><span class="metric-icon green"><i class="bi bi-truck"></i></span><span class="metric-trend">Partners</span></div>
            <div class="metric-value"><?= number_format($summary['suppliers']) ?></div>
            <div class="metric-label">Suppliers</div>
        </article>
        <article class="metric-card dashboard-metric dashboard-metric-sales">
            <div class="metric-card-head"><span class="metric-icon gold"><i class="bi bi-currency-dollar"></i></span><span class="metric-trend"><?= number_format($summary['sales_count']) ?> sales</span></div>
            <div class="metric-value"><?= money($summary['sales_total']) ?></div>
            <div class="metric-label">Today <?= money($summary['sales_today']) ?></div>
        </article>
    </div>

    <div class="dashboard-content-grid">
        <section class="panel dashboard-panel recent-sales-panel">
            <div class="panel-heading">
                <div><h2>Recent sales</h2><p>Your latest transactions</p></div>
                <a class="text-link" href="<?= e(url('sales')) ?>">View all <i class="bi bi-arrow-up-right"></i></a>
            </div>
            <?php if (!$recentSales): ?>
                <div class="empty-state"><i class="bi bi-receipt"></i><strong>No sales recorded yet</strong><span>Sales you record will show up here.</span></div>
            <?php else: ?>
                <div class="table-responsive dashboard-table-wrap">
                    <table class="table align-middle data-table">
                        <thead><tr><th>Sale</th><th>Items</th><th>Date</th><th class="text-end">Total</th></tr></thead>
                        <tbody>
                        <?php foreach ($recentSales as $sale): ?>
                            <tr>
                                <td><a class="table-primary" href="<?= e(url('sales/detail?id=' . $sale['id'])) ?>">#<?= (int) $sale['id'] ?></a></td>
                                <td><?= (int) $sale['item_count'] ?> items</td>
                                <td><?= e(date('M j, Y · g:i A', strtotime($sale['created_at']))) ?></td>
                                <td class="text-end fw-semibold table-total"><?= money($sale['total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="panel dashboard-panel inventory-summary">
            <div class="panel-heading">
                <div><h2>Inventory value</h2><p>Based on current stock levels</p></div>
                <span class="metric-icon blue"><i class="bi bi-wallet2"></i></span>
            </div>
            <div class="inventory-value-block">
                <span class="inventory-value-label">Cost value</span>
                <div class="inventory-value"><?= money($summary['inventory_value']) ?></div>
            </div>
            <div class="inventory-breakdown">
                <div class="summary-line"><span>Potential retail value</span><strong><?= money($summary['retail_value']) ?></strong></div>
                <div class="summary-line"><span>Low-stock products</span><strong class="<?= $summary['low_stock'] ? 'text-warning' : 'text-success' ?>"><?= number_format($summary['low_stock']) ?></strong></div>
            </div>
            <a class="btn btn-outline-secondary dashboard-report-button" href="<?= e(url('reports')) ?>">Open inventory report <i class="bi bi-arrow-right"></i></a>
        </section>
    </div>

    <section class="panel dashboard-panel stock-alerts-panel">
        <div class="panel-heading">
            <div><h2>Stock alerts</h2><p>Products at or below their minimum level</p></div>
            <a class="text-link" href="<?= e(url('products')) ?>">Manage products <i class="bi bi-arrow-up-right"></i></a>
        </div>
        <?php if (!$lowStockProducts): ?>
            <div class="empty-state compact"><i class="bi bi-check2-circle text-success"></i><strong>All stocked up</strong><span>No products are currently below minimum.</span></div>
        <?php else: ?>
            <div class="table-responsive dashboard-table-wrap">
                <table class="table align-middle data-table mb-0">
                    <thead><tr><th>Product</th><th>SKU</th><th>On hand</th><th>Minimum</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($lowStockProducts as $product): ?>
                        <tr>
                            <td class="fw-semibold product-alert-name"><?= e($product['name']) ?></td>
                            <td class="text-muted"><?= e($product['sku']) ?></td>
                            <td class="stock-count"><?= (int) $product['stock_quantity'] ?></td>
                            <td><?= (int) $product['minimum_stock'] ?></td>
                            <td><span class="badge rounded-pill text-bg-warning-subtle"><i class="bi bi-exclamation-circle me-1"></i>Low stock</span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
