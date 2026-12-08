<?php $isCategory = $type === 'categories'; ?>
<?php if ($isCategory): ?>
<div class="categories-page">
    <div class="page-heading categories-heading">
        <div>
            <div class="eyebrow">CATALOG</div>
            <h1>Categories</h1>
            <p>Organize products into clear, manageable groups.</p>
        </div>
    </div>

    <div class="row g-3 categories-layout">
        <div class="col-xl-8">
            <section class="panel categories-panel">
                <div class="panel-heading categories-panel-heading">
                    <div>
                        <h2>Category list</h2>
                        <p><?= count($rows) ?> <?= count($rows) === 1 ? 'category' : 'categories' ?></p>
                    </div>
                </div>

                <?php if (!$rows): ?>
                    <div class="empty-state categories-empty-state">
                        <i class="bi bi-tags"></i>
                        <strong>No categories yet</strong>
                        <span>Add a category using the form.</span>
                    </div>
                <?php else: ?>
                    <div class="categories-table-wrap table-responsive">
                        <table class="table align-middle data-table mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Products</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <td>
                                        <div class="category-name-cell">
                                            <span class="category-icon"><i class="bi bi-tag"></i></span>
                                            <strong><?= e($row['name']) ?></strong>
                                        </div>
                                    </td>
                                    <td class="category-description"><?= e($row['description'] ?: '—') ?></td>
                                    <td><span class="category-product-count"><?= (int) $row['product_count'] ?> <small><?= (int) $row['product_count'] === 1 ? 'product' : 'products' ?></small></span></td>
                                    <td>
                                        <div class="category-actions d-flex justify-content-end gap-2">
                                            <details class="edit-inline category-edit-inline">
                                                <summary class="btn btn-sm action-btn category-edit-action" aria-label="Edit <?= e($row['name']) ?>" title="Edit category">
                                                    <i class="bi bi-pencil"></i>
                                                </summary>
                                                <form class="inline-editor category-inline-editor" method="post" action="<?= e(url($type . '/save')) ?>">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                                    <label class="form-label" for="category-name-<?= (int) $row['id'] ?>">Name</label>
                                                    <input id="category-name-<?= (int) $row['id'] ?>" class="form-control mb-3" name="name" required maxlength="120" value="<?= e($row['name']) ?>">
                                                    <label class="form-label" for="category-description-<?= (int) $row['id'] ?>">Description</label>
                                                    <textarea id="category-description-<?= (int) $row['id'] ?>" class="form-control mb-3" name="description" rows="3"><?= e($row['description'] ?? '') ?></textarea>
                                                    <button class="btn btn-primary btn-sm w-100 category-save-inline" type="submit"><i class="bi bi-check2 me-1"></i>Save changes</button>
                                                </form>
                                            </details>
                                            <form method="post" class="d-inline" action="<?= e(url($type . '/delete')) ?>" data-confirm="Delete this category? It cannot be deleted while products are assigned to it.">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                                <button class="btn btn-sm action-btn category-delete-action" aria-label="Delete <?= e($row['name']) ?>" title="Delete category" type="submit"><i class="bi bi-trash3"></i></button>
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

        <div class="col-xl-4">
            <section class="panel categories-panel categories-add-panel">
                <div class="panel-heading categories-panel-heading">
                    <div>
                        <h2>Add category</h2>
                        <p>Enter the category details below</p>
                    </div>
                </div>
                <form method="post" action="<?= e(url($type . '/save')) ?>" class="vstack gap-3 categories-form">
                    <?= csrf_field() ?>
                    <div>
                        <label class="form-label" for="category-name">Category name <span class="required">*</span></label>
                        <input id="category-name" class="form-control" name="name" required maxlength="120" placeholder="Enter category name">
                    </div>
                    <div>
                        <label class="form-label" for="category-description">Description</label>
                        <textarea id="category-description" class="form-control" name="description" rows="4" placeholder="Add an optional description"></textarea>
                    </div>
                    <button class="btn btn-primary category-add-button" type="submit"><i class="bi bi-plus-lg"></i>Add category</button>
                </form>
            </section>
        </div>
    </div>
</div>
<?php else: ?>
<div class="suppliers-page">
    <div class="page-heading suppliers-heading">
        <div>
            <div class="eyebrow">CATALOG</div>
            <h1>Suppliers</h1>
            <p>Keep supplier contact details and product relationships close at hand.</p>
        </div>
    </div>

    <div class="row g-3 suppliers-layout">
        <div class="col-xl-8">
            <section class="panel suppliers-panel">
                <div class="panel-heading suppliers-panel-heading">
                    <div>
                        <h2>Supplier list</h2>
                        <p><?= count($rows) ?> <?= count($rows) === 1 ? 'supplier' : 'suppliers' ?></p>
                    </div>
                </div>

                <div class="suppliers-toolbar">
                    <div class="search-wrap suppliers-search">
                        <i class="bi bi-search"></i>
                        <input id="supplierSearch" class="form-control" type="search" placeholder="Search suppliers" aria-label="Search suppliers">
                    </div>
                    <div class="suppliers-count"><span id="supplierVisibleCount"><?= count($rows) ?></span> shown</div>
                </div>

                <?php if (!$rows): ?>
                    <div class="empty-state suppliers-empty-state">
                        <i class="bi bi-truck"></i>
                        <strong>No suppliers yet</strong>
                        <span>Add a supplier using the form.</span>
                    </div>
                <?php else: ?>
                    <div class="suppliers-table-wrap table-responsive">
                        <table class="table align-middle data-table mb-0" id="suppliersTable">
                            <thead>
                                <tr>
                                    <th>Supplier</th>
                                    <th>Contact</th>
                                    <th>Email</th>
                                    <th>Products</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($rows as $row): ?>
                                <tr class="supplier-row" data-search="<?= e(strtolower(($row['name'] ?? '') . ' ' . ($row['phone'] ?? '') . ' ' . ($row['email'] ?? '') . ' ' . ($row['address'] ?? ''))) ?>">
                                    <td>
                                        <div class="supplier-name-cell">
                                            <span class="supplier-icon"><i class="bi bi-building"></i></span>
                                            <div>
                                                <strong><?= e($row['name']) ?></strong>
                                                <small><?= e($row['address'] ?: 'No address on file') ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="supplier-contact"><?= e($row['phone'] ?: '—') ?></span></td>
                                    <td><span class="supplier-email"><?= e($row['email'] ?: '—') ?></span></td>
                                    <td><span class="supplier-product-count"><?= (int) $row['product_count'] ?> <small><?= (int) $row['product_count'] === 1 ? 'product' : 'products' ?></small></span></td>
                                    <td>
                                        <div class="supplier-actions d-flex justify-content-end gap-2">
                                            <details class="edit-inline supplier-edit-inline">
                                                <summary class="btn btn-sm action-btn supplier-edit-action" aria-label="Edit <?= e($row['name']) ?>" title="Edit supplier">
                                                    <i class="bi bi-pencil"></i>
                                                </summary>
                                                <form class="inline-editor supplier-inline-editor" method="post" action="<?= e(url($type . '/save')) ?>">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                                    <label class="form-label" for="supplier-name-<?= (int) $row['id'] ?>">Name</label>
                                                    <input id="supplier-name-<?= (int) $row['id'] ?>" class="form-control mb-3" name="name" required maxlength="160" value="<?= e($row['name']) ?>">
                                                    <label class="form-label" for="supplier-phone-<?= (int) $row['id'] ?>">Phone</label>
                                                    <input id="supplier-phone-<?= (int) $row['id'] ?>" class="form-control mb-3" name="phone" value="<?= e($row['phone'] ?? '') ?>">
                                                    <label class="form-label" for="supplier-email-<?= (int) $row['id'] ?>">Email</label>
                                                    <input id="supplier-email-<?= (int) $row['id'] ?>" class="form-control mb-3" type="email" name="email" value="<?= e($row['email'] ?? '') ?>">
                                                    <label class="form-label" for="supplier-address-<?= (int) $row['id'] ?>">Address</label>
                                                    <textarea id="supplier-address-<?= (int) $row['id'] ?>" class="form-control mb-3" name="address" rows="3"><?= e($row['address'] ?? '') ?></textarea>
                                                    <button class="btn btn-primary btn-sm w-100 supplier-save-inline" type="submit"><i class="bi bi-check2 me-1"></i>Save changes</button>
                                                </form>
                                            </details>
                                            <form method="post" class="d-inline" action="<?= e(url($type . '/delete')) ?>" data-confirm="Delete this supplier? It cannot be deleted while products are assigned to it.">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                                <button class="btn btn-sm action-btn supplier-delete-action" aria-label="Delete <?= e($row['name']) ?>" title="Delete supplier" type="submit"><i class="bi bi-trash3"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div class="suppliers-no-results" id="supplierNoResults" hidden>
                            <i class="bi bi-search"></i>
                            <strong>No suppliers match your search</strong>
                            <span>Try a name, phone number, email, or address.</span>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="panel suppliers-panel suppliers-add-panel">
                <div class="panel-heading suppliers-panel-heading">
                    <div>
                        <h2>Add supplier</h2>
                        <p>Enter the supplier details below</p>
                    </div>
                </div>
                <form method="post" action="<?= e(url($type . '/save')) ?>" class="vstack gap-3 suppliers-form">
                    <?= csrf_field() ?>
                    <div>
                        <label class="form-label" for="supplier-name">Supplier name <span class="required">*</span></label>
                        <input id="supplier-name" class="form-control" name="name" required maxlength="160" placeholder="Enter supplier name">
                    </div>
                    <div>
                        <label class="form-label" for="supplier-phone">Contact number</label>
                        <input id="supplier-phone" class="form-control" name="phone" placeholder="Enter phone number">
                    </div>
                    <div>
                        <label class="form-label" for="supplier-email">Email</label>
                        <input id="supplier-email" class="form-control" type="email" name="email" placeholder="name@example.com">
                    </div>
                    <div>
                        <label class="form-label" for="supplier-address">Address</label>
                        <textarea id="supplier-address" class="form-control" name="address" rows="3" placeholder="Enter supplier address"></textarea>
                    </div>
                    <button class="btn btn-primary supplier-add-button" type="submit"><i class="bi bi-plus-lg"></i>Add supplier</button>
                </form>
            </section>
        </div>
    </div>
</div>
<?php endif; ?>
