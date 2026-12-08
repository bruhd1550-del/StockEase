<div class="inventory-page">
    <div class="page-heading inventory-heading">
        <div>
            <div class="eyebrow">STOCK CONTROL</div>
            <h1>Inventory</h1>
            <p>Record incoming stock and adjustments with a complete audit trail.</p>
        </div>
    </div>

    <div class="row g-3 inventory-layout">
        <div class="col-xl-4">
            <section class="panel inventory-panel inventory-form-panel">
                <div class="panel-heading inventory-panel-heading">
                    <div>
                        <h2>Record movement</h2>
                        <p>Stock updates immediately on save</p>
                    </div>
                </div>

                <?php if (!$products): ?>
                    <div class="empty-state inventory-empty-compact">
                        <i class="bi bi-box-seam"></i>
                        <strong>No products available</strong>
                        <span>Add products before recording stock.</span>
                    </div>
                <?php else: ?>
                    <form method="post" action="<?= e(url('inventory/record')) ?>" class="vstack gap-3 inventory-form">
                        <?= csrf_field() ?>
                        <div>
                            <label class="form-label" for="inventory-product">Product <span class="required">*</span></label>
                            <select id="inventory-product" class="form-select" name="product_id" required>
                                <option value="">Select a product</option>
                                <?php foreach ($products as $product): ?>
                                    <option value="<?= (int) $product['id'] ?>"><?= e($product['name']) ?> (<?= e($product['sku']) ?> · <?= (int) $product['stock_quantity'] ?> on hand)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="form-label" for="inventory-movement-type">Movement type <span class="required">*</span></label>
                            <select id="inventory-movement-type" class="form-select" name="movement_type" required>
                                <option value="stock_in">Stock in</option>
                                <option value="adjustment_in">Adjustment — increase</option>
                                <option value="adjustment_out">Adjustment — decrease</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label" for="inventory-quantity">Quantity <span class="required">*</span></label>
                            <input id="inventory-quantity" class="form-control" type="number" min="1" step="1" name="quantity" required placeholder="0">
                        </div>

                        <div>
                            <label class="form-label" for="inventory-reason">Reason <span class="required">*</span></label>
                            <input id="inventory-reason" class="form-control" name="reason" maxlength="255" placeholder="e.g. Supplier delivery" required>
                            <div class="form-text inventory-form-help">Describe why this stock level changed.</div>
                        </div>

                        <button class="btn btn-primary inventory-save-button" type="submit">
                            <i class="bi bi-check2"></i>Save movement
                        </button>
                    </form>
                <?php endif; ?>
            </section>
        </div>

        <div class="col-xl-8">
            <section class="panel inventory-panel inventory-history-panel">
                <div class="panel-heading inventory-panel-heading">
                    <div>
                        <h2>Movement history</h2>
                        <p>Latest 150 stock changes</p>
                    </div>
                    <?php if ($movements): ?><span class="inventory-history-count"><?= count($movements) ?> movements</span><?php endif; ?>
                </div>

                <?php if (!$movements): ?>
                    <div class="empty-state inventory-empty-state">
                        <i class="bi bi-arrow-left-right"></i>
                        <strong>No movements yet</strong>
                        <span>Stock changes and sales will appear here.</span>
                    </div>
                <?php else: ?>
                    <div class="inventory-toolbar">
                        <div class="search-wrap inventory-search">
                            <i class="bi bi-search"></i>
                            <input id="inventorySearch" class="form-control" type="search" placeholder="Search product, SKU, or reason" aria-label="Search inventory movements">
                        </div>
                        <select id="inventoryTypeFilter" class="form-select inventory-type-filter" aria-label="Filter movement type">
                            <option value="all">All movements</option>
                            <option value="in">Stock in / increase</option>
                            <option value="out">Decrease / sale</option>
                        </select>
                    </div>

                    <div class="inventory-table-wrap table-responsive">
                        <table class="table align-middle data-table mb-0" id="inventoryTable">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Type</th>
                                    <th>Change</th>
                                    <th>Balance</th>
                                    <th>Reason</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($movements as $movement): ?>
                                <?php
                                    $movementType = (string) $movement['movement_type'];
                                    $isPositive = in_array($movementType, ['stock_in', 'adjustment_in'], true);
                                    $filterGroup = $isPositive ? 'in' : 'out';
                                ?>
                                <tr class="inventory-row" data-search="<?= e(strtolower(($movement['product_name'] ?? '') . ' ' . ($movement['sku'] ?? '') . ' ' . ($movement['reason'] ?? '') . ' ' . str_replace('_', ' ', $movementType))) ?>" data-group="<?= $filterGroup ?>">
                                    <td>
                                        <div class="inventory-product-cell">
                                            <span class="inventory-product-icon"><i class="bi bi-box-seam"></i></span>
                                            <div>
                                                <strong><?= e($movement['product_name']) ?></strong>
                                                <small><?= e($movement['sku']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="movement-pill <?= $isPositive ? 'positive' : 'negative' ?> <?= e($movementType) ?>">
                                            <i class="bi <?= $isPositive ? 'bi-arrow-down-left' : 'bi-arrow-up-right' ?>"></i>
                                            <?= e(str_replace('_', ' ', ucfirst($movementType))) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="movement-change <?= $isPositive ? 'positive' : 'negative' ?>">
                                            <?= $isPositive ? '+' : '−' ?><?= (int) $movement['quantity'] ?>
                                        </span>
                                    </td>
                                    <td><span class="movement-balance"><?= (int) $movement['quantity_after'] ?></span></td>
                                    <td><span class="movement-reason"><?= e($movement['reason']) ?></span></td>
                                    <td><span class="movement-date"><?= e(date('M j, Y', strtotime($movement['created_at']))) ?><small><?= e(date('g:i A', strtotime($movement['created_at']))) ?></small></span></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div class="inventory-no-results" id="inventoryNoResults" hidden>
                            <i class="bi bi-search"></i>
                            <strong>No movements match the filters</strong>
                            <span>Try another product, reason, or movement type.</span>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>
