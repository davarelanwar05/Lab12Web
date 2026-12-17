<?php $user = Auth::user(); ?>
<section class="content">
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong><?= e($user["nama"]) ?></strong>.</p>
    <p>Email: <?= e($user["email"]) ?></p>
    <p>Role: <span class="badge badge-role-<?= e($user["role"]) ?>"><?= e($user["role"]) ?></span></p>
    <p>
        <a href="<?= e(url('auth/profil')) ?>">Profil Saya</a> |
        <a href="<?= e(url('artikel/index')) ?>">Kelola Artikel</a>
        <?php if (Auth::hasRole("admin")): ?>
            | <a href="<?= e(url('admin/kelola')) ?>">Panel Admin</a>
        <?php endif; ?>
    </p>
    <form class="inline" method="post" action="<?= e(url('auth/logout')) ?>">
        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
        <button type="submit">Logout</button>
    </form>
</section>
