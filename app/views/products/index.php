<div class="page-heading">
    <div><div class="eyebrow">CATALOG</div><h1>Products</h1><p>Track and manage your store’s products.</p></div>
    <a class="btn btn-primary" href="<?= e(url('products/create')) ?>"><i class="bi bi-plus-lg me-2"></i>Add product</a>
</div>
<section class="panel">
    <form class="toolbar" method="get" action="<?= e(url('products')) ?>">
        <div class="search-wrap"><i class="bi bi-search"></i><input name="q" value="<?= e($search) ?>" class="form-control" placeholder="Search by product name or SKU"></div>
        <button class="btn btn-outline-secondary" type="submit">Search</button>
        <?php if ($search !== ''): ?><a class="btn btn-light" href="<?= e(url('products')) ?>">Clear</a><?php endif; ?>
        <span class="ms-auto text-muted small"><?= count($products) ?> products</span>
    </form>
    <?php if (!$products): ?><div class="empty-state"><i class="bi bi-box"></i><strong>No products found</strong><span>Add a product or adjust your search.</span></div><?php else: ?>
    <div class="table-responsive"><table class="table align-middle data-table mb-0"><thead><tr><th>Product</th><th>SKU</th><th>Category</th><th>Supplier</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead><tbody>
    <?php foreach ($products as $product): ?><tr>
        <td><div class="product-cell"><span class="product-icon"><i class="bi bi-box"></i></span><div><strong><?= e($product['name']) ?></strong><small><?= e(mb_strimwidth((string) ($product['description'] ?? ''), 0, 45, '…')) ?></small></div></div></td>
        <td class="text-muted"><?= e($product['sku']) ?></td><td><?= e($product['category_name'] ?? '—') ?></td><td><?= e($product['supplier_name'] ?? '—') ?></td>
        <td class="fw-semibold"><?= money($product['selling_price']) ?></td>
        <td><span class="stock-number <?= (int) $product['stock_quantity'] <= (int) $product['minimum_stock'] ? 'stock-low' : '' ?>"><?= (int) $product['stock_quantity'] ?></span><small class="d-block text-muted">Min <?= (int) $product['minimum_stock'] ?></small></td>
        <td><div class="d-flex gap-1"><a class="btn btn-sm btn-light action-btn" title="Edit" href="<?= e(url('products/edit?id=' . $product['id'])) ?>"><i class="bi bi-pencil"></i></a><form method="post" action="<?= e(url('products/delete')) ?>" data-confirm="Delete this product? Products with movement or sales history cannot be deleted."><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $product['id'] ?>"><button class="btn btn-sm btn-light action-btn text-danger" title="Delete"><i class="bi bi-trash3"></i></button></form></div></td>
    </tr><?php endforeach; ?>
    </tbody></table></div><?php endif; ?>
</section>
