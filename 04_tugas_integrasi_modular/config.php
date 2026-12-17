<?php
// Konfigurasi koneksi database.
// Akun pengguna kini disimpan di tabel `users` (password_hash + role), bukan di file ini.
// Jangan unggah kredensial produksi ke repository publik.
return [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop",
];
