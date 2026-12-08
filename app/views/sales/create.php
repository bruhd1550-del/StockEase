<div class="sales-page sales-create-page">
    <div class="page-heading sales-heading">
        <div>
            <div class="eyebrow">REVENUE</div>
            <h1>New sale</h1>
            <p>Enter quantities for the products included in this transaction.</p>
        </div>
        <a class="btn sales-back-button" href="<?= e(url('sales')) ?>">
            <i class="bi bi-arrow-left"></i><span>Back to sales</span>
        </a>
    </div>

    <form method="post" action="<?= e(url('sales/create')) ?>" id="saleForm">
        <?= csrf_field() ?>
        <section class="panel sales-panel sales-create-panel">
            <div class="panel-heading sales-panel-heading">
                <div>
                    <h2>Available products</h2>
                    <p>Only items currently in stock are shown</p>
                </div>
                <?php if ($products): ?><span class="sales-available-count"><?= count($products) ?> available</span><?php endif; ?>
            </div>

            <?php if (!$products): ?>
                <div class="empty-state sales-empty-state">
                    <i class="bi bi-box-seam"></i>
                    <strong>No products in stock</strong>
                    <span>Stock in products before making a sale.</span>
                </div>
            <?php else: ?>
                <div class="sales-product-toolbar">
                    <div class="search-wrap sales-product-search">
                        <i class="bi bi-search"></i>
                        <input id="saleProductSearch" class="form-control" type="search" placeholder="Search available products" aria-label="Search available products">
                    </div>
                    <span class="sales-selected-summary"><strong id="saleSelectedCount">0</strong> selected</span>
                </div>

                <div class="sales-products-wrap table-responsive">
                    <table class="table align-middle data-table mb-0" id="saleProductsTable">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Unit price</th>
                                <th>Available</th>
                                <th style="width:150px">Quantity</th>
                                <th class="text-end">Line total</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($products as $product): ?>
                            <?php $available = (int) $product['stock_quantity']; ?>
                            <tr class="sale-row" data-price="<?= e($product['selling_price']) ?>" data-search="<?= e(strtolower(($product['name'] ?? '') . ' ' . ($product['sku'] ?? ''))) ?>">
                                <td>
                                    <div class="sale-product-cell">
                                        <span class="sale-product-icon"><i class="bi bi-box-seam"></i></span>
                                        <strong><?= e($product['name']) ?></strong>
                                    </div>
                                </td>
                                <td><span class="sale-sku"><?= e($product['sku']) ?></span></td>
                                <td><strong class="sale-unit-price"><?= money($product['selling_price']) ?></strong></td>
                                <td><span class="sale-available"><i class="bi bi-circle-fill"></i><?= $available ?> available</span></td>
                                <td>
                                    <input class="form-control qty-input" type="number" name="qty[<?= (int) $product['id'] ?>]" min="0" max="<?= $available ?>" step="1" value="0" inputmode="numeric" aria-label="Quantity for <?= e($product['name']) ?>">
                                </td>
                                <td class="text-end"><strong class="line-total">$0.00</strong></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="sales-no-results" id="saleNoResults" hidden>
                        <i class="bi bi-search"></i>
                        <strong>No available products found</strong>
                        <span>Try another product name or SKU.</span>
                    </div>
                </div>

                <div class="sale-total-bar">
                    <div>
                        <span>Sale total</span>
                        <small>Calculated from entered quantities</small>
                    </div>
                    <strong id="saleTotal">$0.00</strong>
                </div>

                <div class="form-actions sales-form-actions">
                    <a class="btn sales-cancel-button" href="<?= e(url('sales')) ?>">Cancel</a>
                    <button class="btn btn-primary sales-complete-button" type="submit"><i class="bi bi-check2-circle"></i>Complete sale</button>
                </div>
            <?php endif; ?>
        </section>
    </form>
</div>
