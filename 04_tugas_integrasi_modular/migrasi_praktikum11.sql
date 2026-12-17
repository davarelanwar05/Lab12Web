-- Migrasi Praktikum 11: tabel users dari Praktikum 10 (id, nama, email) -> mendukung autentikasi.
-- Aman dijalankan pada tabel yang SUDAH berisi data (migrasi bertahap, tanpa password teks biasa).
USE latihan_oop;

-- 1. Tambah kolom baru. password_hash dibuat NULL dahulu agar baris lama tidak error.
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL AFTER email,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user' AFTER password_hash;

-- 2. Akun lama diberi nilai '!' (bukan hash valid): tidak bisa login, tidak ada password asli yang disimpan.
UPDATE users SET password_hash = '!' WHERE password_hash IS NULL;

-- 3. Setelah semua baris terisi, ubah menjadi NOT NULL.
ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- 4. Email harus unik. (Jika baris berikut error "Duplicate key name 'email'",
--    berarti indeks UNIQUE sudah ada dan langkah ini boleh dilewati.)
-- ALTER TABLE users ADD UNIQUE INDEX uq_users_email (email);

-- 5. Menjadikan satu akun sebagai admin (daftar dulu lewat /auth/register, lalu jalankan):
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
