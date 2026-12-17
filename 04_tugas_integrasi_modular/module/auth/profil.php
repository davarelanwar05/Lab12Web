<?php $user = Auth::user(); ?>
<section class="content">
    <h2>Profil Saya</h2>
    <p>Data berikut dibaca dari session login.</p>
    <table class="info">
        <tr><th>Nama</th><td><?= e($user["nama"]) ?></td></tr>
        <tr><th>Email</th><td><?= e($user["email"]) ?></td></tr>
        <tr><th>Role</th><td><span class="badge badge-role-<?= e($user["role"]) ?>"><?= e($user["role"]) ?></span></td></tr>
    </table>
</section>
