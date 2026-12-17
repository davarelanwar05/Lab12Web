<?php
// Praktikum 10 - 4.2 Menggunakan class Form + Latihan 2 (date, required, default, halaman penerima POST)
require_once __DIR__ . '/class/Form.php';

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true])
     ->addField("email", "Email", "email", [], ["required" => true])
     ->addField("pass", "Password", "password", [], ["required" => true])
     ->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true])
     ->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], ["required" => true])
     ->addField("agama", "Agama", "select", [
         "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
         "Hindu" => "Hindu", "Budha" => "Budha",
     ], ["default" => "Islam"])
     ->addField("hobi", "Hobi", "checkbox", [
         "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling",
     ], ["default" => ["Coding"]])
     ->addField("alamat", "Alamat Lengkap", "textarea", [], ["default" => "Bekasi, Jawa Barat"]);

$hasil = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hasil = $_POST;
    unset($hasil["pass"]); // password tidak ditampilkan kembali
    $form->setValues($_POST);
}
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title></head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>

<?php if ($hasil !== null): ?>
    <h3>Data yang dikirim (sudah di-escape)</h3>
    <table border="1" cellpadding="6">
        <?php foreach ($hasil as $k => $v): ?>
            <tr>
                <td><?= $e($k) ?></td>
                <td><?= is_array($v) ? $e(implode(", ", $v)) : $e($v) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>
