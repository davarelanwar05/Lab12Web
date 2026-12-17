<?php
// Praktikum 11 - Logout. Operasi yang mengubah state memakai POST + token CSRF.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect(Auth::check() ? "dashboard/index" : "auth/login");
}
if (!verifyCsrfToken($_POST["csrf_token"] ?? null)) {
    setFlashMessage("error", "Permintaan logout tidak sah.");
    redirect(Auth::check() ? "dashboard/index" : "auth/login");
}

Auth::logout();          // kosongkan $_SESSION, hapus cookie session, session_destroy()
session_start();         // session baru yang bersih, hanya untuk membawa pesan flash
setFlashMessage("success", "Anda telah keluar dari sesi.");
redirect("auth/login");
