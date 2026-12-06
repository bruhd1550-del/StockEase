<?php $user = $_SESSION['user'] ?? null; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'StockEase') ?> · <?= e(env('APP_NAME', 'StockEase')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body>
<?php if ($user): ?>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="<?= e(url('')) ?>"><span class="brand-mark"><i class="bi bi-box-seam"></i></span><span>StockEase</span></a>
        <div class="nav-caption">WORKSPACE</div>
        <nav class="side-nav">
            <a class="<?= ($title ?? '') === 'Dashboard' ? 'active' : '' ?>" href="<?= e(url('')) ?>"><i class="bi bi-grid-1x2"></i> Dashboard</a>
            <a class="<?= ($title ?? '') === 'Products' || str_contains((string) ($title ?? ''), 'product') ? 'active' : '' ?>" href="<?= e(url('products')) ?>"><i class="bi bi-box"></i> Products</a>
            <a class="<?= ($title ?? '') === 'Categories' ? 'active' : '' ?>" href="<?= e(url('categories')) ?>"><i class="bi bi-tags"></i> Categories</a>
            <a class="<?= ($title ?? '') === 'Suppliers' ? 'active' : '' ?>" href="<?= e(url('suppliers')) ?>"><i class="bi bi-truck"></i> Suppliers</a>
            <a class="<?= ($title ?? '') === 'Inventory' ? 'active' : '' ?>" href="<?= e(url('inventory')) ?>"><i class="bi bi-arrow-left-right"></i> Inventory</a>
            <a class="<?= ($title ?? '') === 'Sales' || str_contains((string) ($title ?? ''), 'Sale #') ? 'active' : '' ?>" href="<?= e(url('sales')) ?>"><i class="bi bi-receipt"></i> Sales</a>
            <a class="<?= ($title ?? '') === 'Reports' ? 'active' : '' ?>" href="<?= e(url('reports')) ?>"><i class="bi bi-bar-chart"></i> Reports</a>
        </nav>
        <div class="sidebar-bottom">
            <div class="user-chip"><span class="avatar"><?= e(strtoupper(substr($user['name'], 0, 1))) ?></span><span class="user-meta"><strong><?= e($user['name']) ?></strong><small>Store administrator</small></span></div>
            <form method="post" action="<?= e(url('logout')) ?>"><?= csrf_field() ?><button class="logout-button" type="submit"><i class="bi bi-box-arrow-right"></i> Sign out</button></form>
        </div>
    </aside>
    <div class="main-area">
        <header class="topbar">
            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Toggle navigation"><i class="bi bi-list"></i></button>
            <div class="topbar-title"><?= e($title ?? 'Dashboard') ?></div>
            <div class="topbar-right"><span class="status-dot"></span><span>Store overview</span><span class="topbar-date"><?= e(date('D, M j')) ?></span></div>
        </header>
        <main class="content">
            <?php if ($message = flash('success')): ?><div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?= e($message) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
            <?php if ($message = flash('error')): ?><div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-circle me-2"></i><?= e($message) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php else: ?>
<main class="auth-page">
    <?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
<?php endif; ?>
