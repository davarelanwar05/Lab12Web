<?php
// Praktikum 11 - Login: cari user berdasarkan email, cocokkan dengan password_verify().
if (Auth::check()) {
    redirect("dashboard/index");
}

$errors = [];
$values = [];
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrfToken($_POST["csrf_token"] ?? null)) {
        setFlashMessage("error", "Token keamanan tidak valid.");
        redirect("auth/login");
    }

    $email = trim((string)($_POST["email"] ?? ""));
    $password = (string)($_POST["password"] ?? "");
    $values["email"] = $email;

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);

        // Hash cadangan agar waktu respons relatif sama walau email tidak terdaftar.
        $hash = $user["password_hash"] ?? '$2y$10$uLHj7ZFBysuY1E2RhH5Ty.X6Yxh7M/KzZ4/n0AS76SjSXrwldvhki';
        $cocok = password_verify($password, $hash);

        if ($user && $cocok) {
            Auth::login($user); // session_regenerate_id(true) + simpan id, nama, email, role
            // Hash password lama diperbarui otomatis bila algoritma/cost PHP berubah.
            if (password_needs_rehash($user["password_hash"], PASSWORD_DEFAULT)) {
                $db->update("users", ["password_hash" => password_hash($password, PASSWORD_DEFAULT)], ["id" => (int)$user["id"]]);
            }
            setFlashMessage("success", "Login berhasil. Selamat datang, " . $user["nama"] . "!");
            redirect("dashboard/index");
        }
        // Pesan umum: tidak membocorkan apakah email terdaftar.
        $pesan = "Email atau password tidak sesuai.";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}

$form = new Form(url("auth/login"), "Login");
$form->addHidden("csrf_token", getCsrfToken())
     ->addField("email", "Email", "email", [], ["required" => true])
     ->addField("password", "Password", "password", [], ["required" => true])
     ->setValues($values);
?>
<section class="content">
    <h2>Login</h2>
    <?php if ($pesan !== ""): ?>
        <div class="alert-error"><?= e($pesan) ?></div>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
    <p><a href="<?= e(url('auth/register')) ?>">Belum punya akun? Registrasi</a></p>
</section>
