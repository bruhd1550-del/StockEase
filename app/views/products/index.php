<div class="products-page">
    <div class="page-heading products-heading">
        <div>
            <div class="eyebrow">CATALOG</div>
            <h1>Products</h1>
            <p>Track pricing, categories, suppliers, and stock levels.</p>
        </div>
        <a class="btn btn-primary products-primary-action" href="<?= e(url('products/create')) ?>">
            <i class="bi bi-plus-lg"></i><span>Add product</span>
        </a>
    </div>

    <section class="panel products-panel">
        <form class="toolbar products-toolbar" method="get" action="<?= e(url('products')) ?>">
            <div class="search-wrap products-search">
                <i class="bi bi-search"></i>
                <input name="q" value="<?= e($search) ?>" class="form-control" placeholder="Search by product name or SKU" aria-label="Search products">
            </div>
            <button class="btn btn-primary products-search-button" type="submit">
                <i class="bi bi-search d-md-none"></i><span>Search</span>
            </button>
            <?php if ($search !== ''): ?>
                <a class="btn products-clear-button" href="<?= e(url('products')) ?>"><i class="bi bi-x-lg"></i><span>Clear</span></a>
            <?php endif; ?>
            <div class="products-count ms-auto">
                <span><?= count($products) ?></span> <?= count($products) === 1 ? 'product' : 'products' ?>
            </div>
        </form>

        <?php if (!$products): ?>
            <div class="empty-state products-empty-state">
                <i class="bi bi-box-seam"></i>
                <strong>No products found</strong>
                <span><?= $search !== '' ? 'Try a different search term or clear the search.' : 'Add your first product to get started.' ?></span>
                <?php if ($search !== ''): ?><a class="btn btn-primary" href="<?= e(url('products')) ?>">Clear search</a><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="products-table-wrap table-responsive">
                <table class="table align-middle data-table mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Category</th>
                            <th>Supplier</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($products as $product): ?>
                        <?php
                            $stock = (int) $product['stock_quantity'];
                            $minimum = (int) $product['minimum_stock'];
                            $stockStatus = $stock === 0 ? 'out' : ($stock <= $minimum ? 'low' : 'healthy');
                            $stockLabel = $stock === 0 ? 'Out of stock' : ($stock <= $minimum ? 'Low stock' : 'In stock');
                        ?>
                        <tr>
                            <td>
                                <div class="product-cell">
                                    <span class="product-icon"><i class="bi bi-box-seam"></i></span>
                                    <div>
                                        <strong><?= e($product['name']) ?></strong>
                                        <small><?= e(mb_strimwidth((string) ($product['description'] ?? ''), 0, 48, '…')) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="product-sku"><?= e($product['sku']) ?></span></td>
                            <td><?= e($product['category_name'] ?? '—') ?></td>
                            <td><?= e($product['supplier_name'] ?? '—') ?></td>
                            <td class="product-price"><?= money($product['selling_price']) ?></td>
                            <td>
                                <div class="stock-cell">
                                    <span class="stock-quantity <?= $stockStatus ?>"><?= $stock ?></span>
                                    <span class="stock-status <?= $stockStatus ?>"><?= $stockLabel ?></span>
                                    <small>Min <?= $minimum ?></small>
                                </div>
                            </td>
                            <td>
                                <div class="products-actions d-flex justify-content-end gap-2">
                                    <a class="btn btn-sm action-btn edit-action" title="Edit product" aria-label="Edit <?= e($product['name']) ?>" href="<?= e(url('products/edit?id=' . $product['id'])) ?>"><i class="bi bi-pencil"></i></a>
                                    <form method="post" action="<?= e(url('products/delete')) ?>" data-confirm="Delete this product? Products with movement or sales history cannot be deleted.">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                                        <button class="btn btn-sm action-btn delete-action" title="Delete product" aria-label="Delete <?= e($product['name']) ?>"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
