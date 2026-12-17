<?php
// Pemeriksaan ganda: router sudah menolak non-admin, modul ini tetap memeriksa sendiri.
Auth::requireRole("admin");

$db = new Database();
$users = $db->getAllUsers();
?>
<section class="content">
    <h2>Panel Admin - Kelola Pengguna</h2>
    <p><small>Role diubah lewat database (phpMyAdmin), bukan lewat form publik.</small></p>
    <table>
        <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr></thead>
        <tbody>
        <?php foreach ($users as $row): ?>
            <tr>
                <td><?= (int)$row["id"] ?></td>
                <td><?= e($row["nama"]) ?></td>
                <td><?= e($row["email"]) ?></td>
                <td><span class="badge badge-role-<?= e($row["role"]) ?>"><?= e($row["role"]) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
