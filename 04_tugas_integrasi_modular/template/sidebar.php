<?php $activeModule = $activeModule ?? ""; $authUser = Auth::user(); ?>
<nav>
    <a href="<?= e(url('home/index')) ?>" class="<?= $activeModule === 'home' ? 'active' : '' ?>">Home</a>
    <?php if ($authUser): ?>
        <a href="<?= e(url('dashboard/index')) ?>" class="<?= $activeModule === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
    <?php endif; ?>
    <a href="<?= e(url('profil/index')) ?>" class="<?= $activeModule === 'profil' ? 'active' : '' ?>">Profil</a>
    <a href="<?= e(url('kontak/index')) ?>" class="<?= $activeModule === 'kontak' ? 'active' : '' ?>">Kontak</a>
    <a href="<?= e(url('artikel/index')) ?>" class="<?= $activeModule === 'artikel' ? 'active' : '' ?>">Daftar Artikel</a>
    <?php if ($authUser): ?>
        <a href="<?= e(url('artikel/tambah')) ?>">Tambah Artikel</a>
    <?php endif; ?>
    <a href="<?= e(url('artikel/api-demo')) ?>">Demo API Artikel</a>
    <a href="<?= e(url('user/index')) ?>" class="<?= $activeModule === 'user' ? 'active' : '' ?>">Data User</a>
    <?php if ($authUser): ?>
        <a href="<?= e(url('auth/profil')) ?>">Profil Saya</a>
        <?php if (Auth::hasRole('admin')): ?>
            <a href="<?= e(url('admin/kelola')) ?>" class="<?= $activeModule === 'admin' ? 'active' : '' ?>">Panel Admin</a>
        <?php endif; ?>
        <form class="nav-form" method="post" action="<?= e(url('auth/logout')) ?>">
            <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
            <button type="submit">Logout (<?= e($authUser['nama']) ?>)</button>
        </form>
    <?php else: ?>
        <a href="<?= e(url('auth/login')) ?>" class="<?= $activeModule === 'auth' ? 'active' : '' ?>">Login</a>
        <a href="<?= e(url('auth/register')) ?>">Registrasi</a>
    <?php endif; ?>
</nav>
