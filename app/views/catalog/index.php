<?php $isCategory = $type === 'categories'; ?>
<div class="page-heading">
    <div><div class="eyebrow">CATALOG</div><h1><?= e($title) ?></h1><p><?= $isCategory ? 'Organize products into clear, manageable groups.' : 'Keep supplier contact details close at hand.' ?></p></div>
</div>
<div class="row g-3">
    <div class="col-xl-8">
        <section class="panel">
            <div class="panel-heading"><div><h2><?= e($title) ?> list</h2><p><?= count($rows) ?> records</p></div></div>
            <?php if (!$rows): ?><div class="empty-state"><i class="bi bi-<?= $isCategory ? 'tags' : 'truck' ?>"></i><strong>No <?= strtolower(e($title)) ?> yet</strong><span>Add one using the form.</span></div><?php else: ?>
            <div class="table-responsive"><table class="table align-middle data-table"><thead><tr>
                <th>Name</th><?php if ($isCategory): ?><th>Description</th><?php else: ?><th>Contact</th><th>Email</th><?php endif; ?><th>Products</th><th>Actions</th>
            </tr></thead><tbody>
            <?php foreach ($rows as $row): ?><tr>
                <td><strong><?= e($row['name']) ?></strong></td>
                <?php if ($isCategory): ?><td class="text-muted"><?= e($row['description'] ?: '—') ?></td><?php else: ?><td><?= e($row['phone'] ?: '—') ?></td><td><?= e($row['email'] ?: '—') ?></td><?php endif; ?>
                <td><span class="badge rounded-pill bg-light text-dark"><?= (int) $row['product_count'] ?></span></td>
                <td><details class="edit-inline"><summary class="btn btn-sm btn-light action-btn" aria-label="Edit"><i class="bi bi-pencil"></i></summary>
                    <form class="inline-editor" method="post" action="<?= e(url($type . '/save')) ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                        <label class="form-label">Name</label><input class="form-control mb-2" name="name" required maxlength="<?= $isCategory ? '120' : '160' ?>" value="<?= e($row['name']) ?>">
                        <?php if ($isCategory): ?><label class="form-label">Description</label><textarea class="form-control mb-2" name="description" rows="2"><?= e($row['description'] ?? '') ?></textarea>
                        <?php else: ?><label class="form-label">Phone</label><input class="form-control mb-2" name="phone" value="<?= e($row['phone'] ?? '') ?>"><label class="form-label">Email</label><input class="form-control mb-2" type="email" name="email" value="<?= e($row['email'] ?? '') ?>"><label class="form-label">Address</label><textarea class="form-control mb-2" name="address" rows="2"><?= e($row['address'] ?? '') ?></textarea><?php endif; ?>
                        <button class="btn btn-primary btn-sm">Save changes</button>
                    </form>
                </details>
                <form method="post" class="d-inline" action="<?= e(url($type . '/delete')) ?>" data-confirm="Delete this record? It cannot be deleted while products still reference it."><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="btn btn-sm btn-light action-btn text-danger" aria-label="Delete"><i class="bi bi-trash3"></i></button></form></td>
            </tr><?php endforeach; ?>
            </tbody></table></div><?php endif; ?>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="panel">
            <div class="panel-heading"><div><h2>Add <?= $isCategory ? 'category' : 'supplier' ?></h2><p>Enter the details below</p></div></div>
            <form method="post" action="<?= e(url($type . '/save')) ?>" class="vstack gap-3">
                <?= csrf_field() ?><div><label class="form-label"><?= $isCategory ? 'Category' : 'Supplier' ?> name <span class="required">*</span></label><input class="form-control" name="name" required maxlength="<?= $isCategory ? '120' : '160' ?>"></div>
                <?php if ($isCategory): ?><div><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"></textarea></div>
                <?php else: ?><div><label class="form-label">Contact number</label><input class="form-control" name="phone"></div><div><label class="form-label">Email</label><input class="form-control" type="email" name="email"></div><div><label class="form-label">Address</label><textarea class="form-control" name="address" rows="3"></textarea></div><?php endif; ?>
                <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add <?= $isCategory ? 'category' : 'supplier' ?></button>
            </form>
        </section>
    </div>
</div>
