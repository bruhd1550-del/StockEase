<section class="login-card">
    <a class="login-brand" href="<?= e(url('login')) ?>"><span class="brand-mark"><i class="bi bi-box-seam"></i></span> StockEase</a>
    <div class="login-heading">
        <div class="eyebrow">WELCOME BACK</div>
        <h1>Sign in to your store</h1>
        <p>Manage your inventory, sales, and suppliers in one place.</p>
    </div>
    <form method="post" action="<?= e(url('login')) ?>" class="vstack gap-3">
        <?= csrf_field() ?>
        <div><label class="form-label" for="email">Email address</label><input class="form-control form-control-lg" id="email" name="email" type="email" autocomplete="username" required autofocus></div>
        <div><label class="form-label" for="password">Password</label><input class="form-control form-control-lg" id="password" name="password" type="password" autocomplete="current-password" required></div>
        <button class="btn btn-primary btn-lg w-100 mt-2" type="submit">Sign in <i class="bi bi-arrow-right ms-1"></i></button>
    </form>
    <div class="login-hint"><i class="bi bi-info-circle"></i> Demo account: admin@stockease.local / password</div>
</section>
