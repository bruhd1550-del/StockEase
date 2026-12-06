<div class="page-heading">
    <div><div class="eyebrow">CATALOG</div><h1><?= e($product ? 'Edit product' : 'Add product') ?></h1><p><?= e($product ? 'Update product information and stock settings.' : 'Add a new item to your product catalog.') ?></p></div>
    <a class="btn btn-outline-secondary" href="<?= e(url('products')) ?>"><i class="bi bi-arrow-left me-2"></i>Back to products</a>
</div>
<section class="panel form-panel">
    <form method="post" action="<?= e(url($product ? 'products/edit' : 'products/create')) ?>">
        <?= csrf_field() ?><?php if ($product): ?><input type="hidden" name="id" value="<?= (int) $product['id'] ?>"><?php endif; ?>
        <div class="form-section-title">Product details</div>
        <div class="row g-3">
            <div class="col-md-7"><label class="form-label">Product name <span class="required">*</span></label><input class="form-control" name="name" maxlength="180" required value="<?= e($product['name'] ?? '') ?>"></div>
            <div class="col-md-5"><label class="form-label">SKU <span class="required">*</span></label><input class="form-control" name="sku" maxlength="80" required value="<?= e($product['sku'] ?? '') ?>"><div class="form-text">Must be unique in your catalog.</div></div>
            <div class="col-md-6"><label class="form-label">Category</label><select class="form-select" name="category_id"><option value="">Uncategorized</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (string) ($product['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><label class="form-label">Supplier</label><select class="form-select" name="supplier_id"><option value="">No supplier</option><?php foreach ($suppliers as $supplier): ?><option value="<?= (int) $supplier['id'] ?>" <?= (string) ($product['supplier_id'] ?? '') === (string) $supplier['id'] ? 'selected' : '' ?>><?= e($supplier['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?= e($product['description'] ?? '') ?></textarea></div>
        </div>
        <div class="form-section-title mt-4">Pricing & stock</div>
        <div class="row g-3">
            <div class="col-md-3"><label class="form-label">Purchase price <span class="required">*</span></label><div class="input-group"><span class="input-group-text">$</span><input class="form-control" type="number" step="0.01" min="0" name="purchase_price" required value="<?= e($product['purchase_price'] ?? '0.00') ?>"></div></div>
            <div class="col-md-3"><label class="form-label">Selling price <span class="required">*</span></label><div class="input-group"><span class="input-group-text">$</span><input class="form-control" type="number" step="0.01" min="0" name="selling_price" required value="<?= e($product['selling_price'] ?? '0.00') ?>"></div></div>
            <div class="col-md-3"><label class="form-label">Stock quantity <span class="required">*</span></label><input class="form-control" type="number" min="0" step="1" name="stock_quantity" required value="<?= e($product['stock_quantity'] ?? '0') ?>"></div>
            <div class="col-md-3"><label class="form-label">Minimum stock <span class="required">*</span></label><input class="form-control" type="number" min="0" step="1" name="minimum_stock" required value="<?= e($product['minimum_stock'] ?? '0') ?>"></div>
        </div>
        <div class="form-actions"><a class="btn btn-light" href="<?= e(url('products')) ?>">Cancel</a><button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i><?= e($product ? 'Save changes' : 'Add product') ?></button></div>
    </form>
</section>
