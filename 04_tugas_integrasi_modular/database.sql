-- Praktikum 10 + 11 - PHP OOP, Framework Modular, Autentikasi dan Manajemen Sesi
-- Untuk instalasi BARU. Jika database latihan_oop sudah ada dari Praktikum 10,
-- jalankan migrasi_praktikum11.sql sebagai gantinya.
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'draft',
    tag VARCHAR(100) NOT NULL DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Data contoh. Nilai '!' pada password_hash bukan hash yang valid, sehingga akun
-- contoh ini tampil di "Data User" tetapi TIDAK dapat dipakai login.
-- Buat akun yang bisa login lewat halaman /auth/register.
INSERT INTO users (nama, email, password_hash, role) VALUES
    ('Davarel Radivan Anwar', 'davarel.312510384@mhs.pelitabangsa.ac.id', '!', 'user'),
    ('Budi Santoso', 'budi@example.com', '!', 'user');

INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES
    ('Mengenal OOP di PHP', 'Teknologi', 'publish', 'php,oop', 'Class adalah cetak biru, object adalah instance dari class tersebut.'),
    ('Routing dengan Front Controller', 'Pendidikan', 'draft', 'php,web', 'Semua request masuk lewat index.php lalu diarahkan ke modul yang tepat.');
