<div class="products-page products-form-page">
    <div class="page-heading products-heading">
        <div>
            <div class="eyebrow">CATALOG</div>
            <h1><?= e($product ? 'Edit product' : 'Add product') ?></h1>
            <p><?= e($product ? 'Update product information and stock settings.' : 'Add a new item to your product catalog.') ?></p>
        </div>
        <a class="btn products-back-button" href="<?= e(url('products')) ?>">
            <i class="bi bi-arrow-left"></i><span>Back to products</span>
        </a>
    </div>

    <section class="panel form-panel products-form-panel">
        <form method="post" action="<?= e(url($product ? 'products/edit' : 'products/create')) ?>">
            <?= csrf_field() ?>
            <?php if ($product): ?><input type="hidden" name="id" value="<?= (int) $product['id'] ?>"><?php endif; ?>

            <div class="form-section-title">
                <span class="form-section-icon"><i class="bi bi-box-seam"></i></span>
                <span><strong>Product details</strong><small>Basic catalog information</small></span>
            </div>
            <div class="row g-3">
                <div class="col-md-7">
                    <label class="form-label" for="product-name">Product name <span class="required">*</span></label>
                    <input id="product-name" class="form-control" name="name" maxlength="180" required value="<?= e($product['name'] ?? '') ?>" placeholder="Enter product name">
                </div>
                <div class="col-md-5">
                    <label class="form-label" for="product-sku">SKU <span class="required">*</span></label>
                    <input id="product-sku" class="form-control" name="sku" maxlength="80" required value="<?= e($product['sku'] ?? '') ?>" placeholder="Unique SKU">
                    <div class="form-text">Must be unique in your catalog.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="product-category">Category</label>
                    <select id="product-category" class="form-select" name="category_id">
                        <option value="">Uncategorized</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>" <?= (string) ($product['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="product-supplier">Supplier</label>
                    <select id="product-supplier" class="form-select" name="supplier_id">
                        <option value="">No supplier</option>
                        <?php foreach ($suppliers as $supplier): ?>
                            <option value="<?= (int) $supplier['id'] ?>" <?= (string) ($product['supplier_id'] ?? '') === (string) $supplier['id'] ? 'selected' : '' ?>><?= e($supplier['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label" for="product-description">Description</label>
                    <textarea id="product-description" class="form-control" name="description" rows="4" placeholder="Add an optional product description"><?= e($product['description'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-section-title pricing-section">
                <span class="form-section-icon"><i class="bi bi-currency-dollar"></i></span>
                <span><strong>Pricing & stock</strong><small>Set costs, selling price, and inventory thresholds</small></span>
            </div>
            <div class="row g-3">
                <div class="col-md-3 col-sm-6">
                    <label class="form-label" for="purchase-price">Purchase price <span class="required">*</span></label>
                    <div class="input-group"><span class="input-group-text">$</span><input id="purchase-price" class="form-control" type="number" step="0.01" min="0" name="purchase_price" required value="<?= e($product['purchase_price'] ?? '0.00') ?>"></div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label" for="selling-price">Selling price <span class="required">*</span></label>
                    <div class="input-group"><span class="input-group-text">$</span><input id="selling-price" class="form-control" type="number" step="0.01" min="0" name="selling_price" required value="<?= e($product['selling_price'] ?? '0.00') ?>"></div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label" for="stock-quantity">Stock quantity <span class="required">*</span></label>
                    <input id="stock-quantity" class="form-control" type="number" min="0" step="1" name="stock_quantity" required value="<?= e($product['stock_quantity'] ?? '0') ?>">
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label" for="minimum-stock">Minimum stock <span class="required">*</span></label>
                    <input id="minimum-stock" class="form-control" type="number" min="0" step="1" name="minimum_stock" required value="<?= e($product['minimum_stock'] ?? '0') ?>">
                </div>
            </div>

            <div class="form-actions">
                <a class="btn products-cancel-button" href="<?= e(url('products')) ?>">Cancel</a>
                <button class="btn btn-primary products-save-button" type="submit">
                    <i class="bi bi-check2"></i><?= e($product ? 'Save changes' : 'Add product') ?>
                </button>
            </div>
        </form>
    </section>
</div>
