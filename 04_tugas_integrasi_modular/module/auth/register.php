<?php
// Praktikum 11 - Registrasi publik. Password di-hash sebelum disimpan; role selalu "user".
if (Auth::check()) {
    redirect("dashboard/index");
}

$errors = [];
$values = [];
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrfToken($_POST["csrf_token"] ?? null)) {
        setFlashMessage("error", "Token keamanan tidak valid.");
        redirect("auth/register");
    }

    $nama = trim((string)($_POST["nama"] ?? ""));
    $email = trim((string)($_POST["email"] ?? ""));
    $password = (string)($_POST["password"] ?? "");
    $konfirmasi = (string)($_POST["konfirmasi"] ?? "");
    $values = ["nama" => $nama, "email" => $email];

    // Validasi sisi server (atribut required di HTML tidak cukup).
    if ($nama === "") {
        $errors["nama"] = "Nama wajib diisi.";
    } elseif (mb_strlen($nama) > 100) {
        $errors["nama"] = "Nama maksimal 100 karakter.";
    }
    if (!validasiEmail($email)) {
        $errors["email"] = "Email harus berformat valid.";
    } elseif (mb_strlen($email) > 120) {
        $errors["email"] = "Email maksimal 120 karakter.";
    }
    if (strlen($password) < 8) {
        $errors["password"] = "Password minimal 8 karakter.";
    } elseif (strlen($password) > 72) {
        $errors["password"] = "Password maksimal 72 karakter."; // batas bcrypt
    }
    if (!isset($errors["password"]) && $password !== $konfirmasi) {
        $errors["konfirmasi"] = "Konfirmasi password tidak sama.";
    }

    if (!$errors) {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $errors["email"] = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                // Role tidak diambil dari form: registerUser() mengunci role "user".
                if ($db->registerUser($nama, $email, $hash)) {
                    setFlashMessage("success", "Registrasi berhasil. Silakan login.");
                    redirect("auth/login");
                }
                $pesan = "Registrasi gagal.";
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) { // balapan: email didaftarkan bersamaan (UNIQUE)
                $errors["email"] = "Email sudah terdaftar.";
            } else {
                error_log($e->getMessage());
                $pesan = "Terjadi kesalahan pada proses registrasi.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}

$form = new Form(url("auth/register"), "Daftar");
$form->addHidden("csrf_token", getCsrfToken())
     ->addField("nama", "Nama", "text", [], ["required" => true])
     ->addField("email", "Email", "email", [], ["required" => true])
     ->addField("password", "Password", "password", [], ["required" => true, "placeholder" => "minimal 8 karakter"])
     ->addField("konfirmasi", "Konfirmasi Password", "password", [], ["required" => true])
     ->setValues($values)
     ->setErrors($errors);
?>
<section class="content">
    <h2>Registrasi Pengguna</h2>
    <?php if ($pesan !== ""): ?>
        <div class="alert-error"><?= e($pesan) ?></div>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
    <p><a href="<?= e(url('auth/login')) ?>">Sudah punya akun? Login</a></p>
</section>
