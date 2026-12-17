<?php
// Latihan 3 - uji koneksi dan operasi class Database
require_once __DIR__ . '/class/Database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Uji Class Database</title></head>
<body>
<h2>Uji Class Database</h2>
<?php
try {
    $db = new Database();
    echo "<p>Koneksi database berhasil.</p>";

    // insert (prepared statement) - tanda kutip & karakter khusus aman
    $email = "uji" . time() . "@example.com";
    $ok = $db->insertUser("Uji O'Reilly \"Test\"; DROP TABLE users;--", $email);
    echo "<p>Insert: " . ($ok ? "berhasil" : "gagal") . "</p>";

    echo "<h3>Seluruh data user</h3><ul>";
    foreach ($db->getAllUsers() as $u) {
        echo "<li>#" . (int)$u["id"] . " - " . htmlspecialchars($u["nama"]) . " (" . htmlspecialchars($u["email"]) . ")</li>";
    }
    echo "</ul>";

    // delete data uji yang barusan dibuat
    $row = $db->fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
    if ($row) {
        echo "<p>Delete data uji: " . ($db->deleteUser($row["id"]) ? "berhasil" : "gagal") . "</p>";
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "<p>" . htmlspecialchars($e instanceof RuntimeException ? $e->getMessage() : "Terjadi kesalahan saat menguji database.") . "</p>";
}
?>
<p>Karena memakai prepared statement, string berisi tanda kutip dan perintah SQL tersimpan sebagai data biasa, bukan dieksekusi.</p>
</body>
</html>
