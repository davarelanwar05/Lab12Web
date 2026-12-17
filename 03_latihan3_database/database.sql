CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

INSERT INTO users (nama, email) VALUES
    ('Davarel Radivan Anwar', 'davarel.312510384@mhs.pelitabangsa.ac.id'),
    ('Budi Santoso', 'budi@example.com');
