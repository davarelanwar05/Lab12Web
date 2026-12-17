# Lab12Web - PHP OOP, Framework Modular, dan Autentikasi Session

**Praktikum 11** menambahkan registrasi, login, logout, session, dan hak akses (role) ke base project Praktikum 10.
**Praktikum 12** menambahkan REST API (JSON) untuk artikel dan halaman dinamis berbasis Fetch/AJAX.

Praktikum 10 Pemrograman Web: class & object, class library (`Form`, `Database`), serta
kerangka aplikasi modular dengan front controller, routing whitelist, template, dan URL rewrite.
Aplikasi CRUD dari **Lab9Web** (PDO + routing `?page=`) diintegrasikan ke struktur OOP + modular ini.

| Keterangan      | Data                          |
| --------------- | ----------------------------- |
| **Nama**        | Davarel Radivan Anwar         |
| **Kelas**       | I251D                         |
| **NIM**         | 312510384                     |
| **Mata Kuliah** | Pemrograman Web               |
| **Dosen**       | Agung Nugroho, S.Kom., M.Kom. |

## Deskripsi Project

- Semua request masuk lewat `index.php` (front controller) dan diarahkan oleh router ke modul.
- Class library `Form` membangun form dinamis (text, textarea, select, radio, checkbox, password, date, email),
  mendukung atribut `required`, nilai `default`, pengisian ulang nilai, dan pesan error per field.
- Class library `Database` (MySQLi) mengelola koneksi dan operasi data dengan prepared statement.
- Modul **artikel** (CRUD baru) dan modul **user** (CRUD dari Lab9Web), plus modul home, profil, kontak, dan auth.
- Route tambah/ubah/hapus dilindungi login. Form dilindungi token CSRF.
- **Praktikum 11:** class `Auth`, modul `auth` (register, login, logout, profil), modul `dashboard`, dan modul `admin`
  (khusus role admin). Akun disimpan di tabel `users` (`password_hash` + `role`), bukan lagi di `config.php`.

## Kebutuhan Perangkat

- PHP 8.1+ (ekstensi `mysqli`, `mbstring`) dan Apache dengan `mod_rewrite` (XAMPP/Laragon)
- MySQL/MariaDB
- Browser dan Visual Studio Code

## Instalasi

1. Salin folder repository ke `C:\xampp\htdocs\Lab10Web` (nama folder harus `Lab10Web`).
   Jika memakai nama folder lain, ubah `RewriteBase` di `04_tugas_integrasi_modular/.htaccess`.
2. Aktifkan `mod_rewrite` dan pastikan `AllowOverride All` untuk docroot (default XAMPP sudah aktif).
3. Jalankan Apache dan MySQL, lalu siapkan database (lihat bawah).
4. Latihan 1-3 dibuka langsung, mis. `http://localhost/Lab10Web/01_latihan1_oop/mobil.php`.
   Tugas integrasi dibuka di `http://localhost/Lab10Web/04_tugas_integrasi_modular/`.

## Konfigurasi Database

1. Import `04_tugas_integrasi_modular/database.sql` lewat phpMyAdmin (atau `mysql -u root < database.sql`).
   File ini membuat database `latihan_oop` dengan tabel `users` (sudah memuat `password_hash` dan `role`) dan `artikel`
   beserta data contoh. Jika database dari Praktikum 10 **sudah ada dan berisi data**, jalankan
   `04_tugas_integrasi_modular/migrasi_praktikum11.sql` (migrasi bertahap, tidak menghapus data).
   (Latihan 3 memakai `03_latihan3_database/database.sql`, berisi tabel `users` saja pada database yang sama.)
2. Sesuaikan `config.php` di folder latihan/tugas yang dijalankan bila perlu (`host`, `username`, `password`, `db_name`).
3. Akun login dibuat lewat halaman registrasi `/auth/register` (password disimpan sebagai hash `password_hash()`).
   Dua akun contoh dari `database.sql` hanya tampil di "Data User" dan tidak bisa dipakai login
   (kolom `password_hash` berisi `!`, bukan hash valid). Tidak ada password asli yang disimpan di repository.
4. Menjadikan satu akun sebagai admin (daftar dulu lewat form, lalu jalankan di phpMyAdmin):
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
   ```
   Role admin tidak bisa dipilih pada registrasi publik.

## Struktur Folder

```
Lab10Web/
├── README.md
├── screenshots/                   # bukti hasil praktikum
├── 01_latihan1_oop/               # Latihan 1: class & object dasar
│   ├── mobil.php
│   ├── Mahasiswa.php
│   └── produk.php                 # pengayaan A
├── 02_latihan2_form/              # Latihan 2: class Form dinamis
│   ├── class/Form.php
│   └── form_input.php
├── 03_latihan3_database/          # Latihan 3: class Database & MySQLi
│   ├── class/Database.php
│   ├── config.php
│   ├── database.sql
│   └── test_db.php
└── 04_tugas_integrasi_modular/    # Tugas integrasi utama (CRUD modular)
    ├── .htaccess                  # URL rewrite ke index.php
    ├── config.php                 # konfigurasi database
    ├── database.sql               # skema baru (users + password_hash + role)
    ├── migrasi_praktikum11.sql    # migrasi tabel users Praktikum 10 -> 11
    ├── index.php                  # front controller + router (whitelist) + session_start()
    ├── api/artikel.php            # [P12] endpoint REST API artikel (JSON)
    ├── class/                     # Form.php, Database.php, Auth.php [P11]
    ├── helpers/functions.php      # e(), url(), redirect(), flash, CSRF (dari Lab9Web)
    ├── module/
    │   ├── home/ profil/ kontak/
    │   ├── auth/                  # login, logout, register [P11], profil [P11]
    │   ├── dashboard/             # index [P11, wajib login]
    │   ├── admin/                 # kelola [P11, wajib role admin]
    │   ├── artikel/               # index, tambah, ubah, hapus, api-demo [P12]
    │   └── user/                  # index, tambah, ubah, hapus  <- CRUD dari Lab9Web
    ├── template/                  # header, sidebar, footer, 404, 403 [P11]
    └── assets/                    # css/style.css, js/artikel-api.js [P12]
```

## Daftar Route

URL berformat `/Lab10Web/04_tugas_integrasi_modular/<modul>/<halaman>`. Route di luar daftar ini menghasilkan **404**.

| Route               | Keterangan                   | Login |
| ------------------- | ---------------------------- | ----- |
| `home/index`        | Halaman utama (default)      | -     |
| `profil/index`      | Profil mahasiswa             | -     |
| `kontak/index`      | Form kontak (class Form)     | -     |
| `artikel/index`     | Daftar artikel               | -     |
| `artikel/tambah`    | Tambah artikel               | Ya    |
| `artikel/ubah?id=N` | Ubah artikel                 | Ya    |
| `artikel/hapus`     | Hapus artikel (POST + CSRF)  | Ya    |
| `artikel/api-demo`  | Demo Fetch ke API [P12]      | - (tulis butuh login di API) |
| `user/index`        | Daftar pengguna              | -     |
| `user/tambah`       | Tambah pengguna              | Ya    |
| `user/ubah?id=N`    | Ubah pengguna                | Ya    |
| `user/hapus`        | Hapus pengguna (POST + CSRF) | Ya    |
| `auth/register`     | Registrasi pengguna          | -     |
| `auth/login`        | Login (email + password)     | -     |
| `auth/logout`       | Logout (POST + CSRF)         | -     |
| `auth/profil`       | Profil saya (data session)   | Ya    |
| `dashboard/index`   | Dashboard                    | Ya    |
| `admin/kelola`      | Daftar pengguna + role       | Admin (403 jika bukan) |

Latihan 1-3 adalah file PHP biasa yang dibuka langsung, tanpa router.

## Langkah Pengujian

1. `01_latihan1_oop/mobil.php` dan `Mahasiswa.php`: object bersifat independen.
2. `02_latihan2_form/form_input.php`: semua tipe input tampil; kirim form, cek hasil ter-escape dan checkbox multi-nilai.
3. `03_latihan3_database/test_db.php`: muncul "Koneksi database berhasil", insert/delete berhasil.
4. Di folder 04: `/artikel/index` dan `/user/index` tampil tanpa login (tanpa tombol aksi).
5. Buka `/artikel/tambah` tanpa login: diarahkan ke `/auth/login`.
6. Login dengan password salah: muncul pesan umum "Email atau password tidak sesuai." Login dengan akun hasil registrasi: masuk ke dashboard.
7. Artikel: tambah dengan field kosong (error tampil, input tidak hilang), tambah valid, ubah, hapus.
8. User: tambah, tambah email yang sama (pesan "Email sudah terdaftar"), ubah, hapus.
9. Uji input berisi tanda kutip dan `<script>` : tersimpan apa adanya dan tampil ter-escape.
10. Buka `/admin/rahasia`, `/artikel/index/extra`, `/module/artikel/index`: 404 / 403.
11. Logout, lalu akses `/user/tambah`: diarahkan ke login.

## Penjelasan: Mengapa Input Tidak Boleh Langsung Digabung ke SQL

Jika nilai input digabung ke string SQL, pengguna bisa menyisipkan potongan SQL (SQL injection),
misalnya `' OR 1=1 --` atau `'; DROP TABLE users; --`. Dengan prepared statement, struktur query dikirim
terpisah dari datanya sehingga nilai selalu diperlakukan sebagai data. Nama tabel/kolom tidak bisa
di-bind, jadi `Database` memvalidasinya dengan regex dan `get()` hanya menerima urutan `kolom [ASC|DESC]`.

## Perubahan dari Lab9Web

- Routing `index.php?page=user/list` diganti PATH_INFO + `.htaccess`: `/user/index`.
- Akses database dari PDO diganti class `Database` (MySQLi, prepared statement).
- Form HTML manual diganti class `Form` (token CSRF lewat `addHidden`).
- `views/` menjadi `template/` (+ sidebar), `modules/` menjadi `module/`, `config/database.php` menjadi `config.php`.
- Nama route CRUD: `list/add/edit/delete` menjadi `index/tambah/ubah/hapus`.
- Login memakai `password_verify` terhadap hash, ditambah CSRF dan `session_regenerate_id`.
- **Praktikum 11:** login tidak lagi memakai satu akun admin di `config.php`, melainkan tabel `users`
  (email + `password_hash` + `role`). Penanda login berubah dari `$_SESSION['user_login']` (string)
  menjadi `$_SESSION['user']` (id, nama, email, role) yang dikelola class `Auth`.

## Kendala dan Solusi

| Kendala                                                                              | Solusi                                                                                               |
| ------------------------------------------------------------------------------------ | ---------------------------------------------------------------------------------------------------- |
| Router Lab9 memakai query string `?page=`, sedangkan Praktikum 10 memakai path URL   | Memakai PATH_INFO dan aturan `RewriteRule ^(.*)$ index.php/$1` di `.htaccess`                        |
| `Cannot modify header information` saat `redirect` dipanggil setelah template dimuat | `ob_start()` di `index.php` dan fungsi `redirect()` yang membersihkan buffer sebelum mengirim header |
| Email duplikat menyebabkan error database (kolom `UNIQUE`)                           | Menangkap `mysqli_sql_exception` kode 1062 dan menampilkan pesan pada field email                    |
| URL/CSS rusak jika nama folder berbeda                                               | `BASE_URL` dihitung otomatis dari `SCRIPT_NAME`; `RewriteBase` disesuaikan dengan lokasi folder 04   |
| Password admin tertulis polos di kode Lab9                                           | Disimpan sebagai hash di `config.php`, diverifikasi dengan `password_verify`                         |


---

# Praktikum 11 - Autentikasi dan Manajemen Sesi

## Perubahan File

| File | Perubahan |
| ---- | --------- |
| `class/Database.php` | + `findUserByEmail()`, `registerUser()`; `insertUser()` kini menerima hash + role; `getAllUsers()` memuat role |
| `class/Auth.php` | **Baru.** `check()`, `user()`, `hasRole()`, `login()`, `logout()`, `requireLogin()`, `requireRole()` |
| `index.php` | Cookie session aman (HttpOnly, SameSite), muat `Auth`, route baru, `$protectedRoutes`, `$roleRoutes` |
| `module/auth/` | `register.php`, `login.php` (ditulis ulang), `logout.php` (ditulis ulang), `profil.php` |
| `module/dashboard/index.php` | **Baru** |
| `module/admin/kelola.php` | **Baru**, `Auth::requireRole('admin')` |
| `module/user/*` | Form tambah user meminta password (di-hash); user tidak bisa menghapus akunnya sendiri; kolom role |
| `template/sidebar.php`, `template/403.php` | Menu mengikuti status login/role; halaman 403 |
| `database.sql`, `migrasi_praktikum11.sql` | Skema `users` + migrasi |

## Skema Tabel `users`

| Kolom           | Tipe         | Keterangan                          |
| --------------- | ------------ | ----------------------------------- |
| `id`            | INT, PK, AI  |                                     |
| `nama`          | VARCHAR(100) |                                     |
| `email`         | VARCHAR(120) | UNIQUE                              |
| `password_hash` | VARCHAR(255) | hasil `password_hash()`             |
| `role`          | VARCHAR(20)  | default `user`; `admin` lewat DB    |

## Pengujian Praktikum 11

| No | Skenario | Hasil |
| -- | -------- | ----- |
| 1 | Akses `/auth/register` | Form tampil |
| 2 | Registrasi kosong / email tidak valid | Ditolak server |
| 3 | Password < 8 karakter | Ditolak |
| 4 | Email sudah dipakai | "Email sudah terdaftar." |
| 5 | Registrasi valid | Tersimpan; `password_hash` berawalan `$2y$`; role tetap `user` walau form dimanipulasi |
| 6 | Login password salah / email tak terdaftar | Pesan umum yang sama |
| 7 | Login benar | Session dibuat, dashboard terbuka |
| 8 | Dashboard tanpa login | Dialihkan ke login |
| 9 | Refresh dashboard | Tetap login |
| 10 | Logout lalu akses dashboard | Ditolak (dialihkan ke login) |
| 11 | Route tak terdaftar | 404 |
| 12 | Role `user` membuka `/admin/kelola` | 403 |

Seluruh skenario di atas sudah dijalankan pada Apache + MariaDB (PHP 8.3) dan lolos.
Screenshot untuk laporan dimasukkan ke folder `screenshots/` (struktur direktori, registrasi, hash di phpMyAdmin,
login, dashboard, logout, akses tanpa login, 403).

## Catatan Keamanan

- Password hanya disimpan sebagai hash; diperiksa dengan `password_verify()`; hash diperbarui otomatis bila perlu (`password_needs_rehash`).
- `session_regenerate_id(true)` setelah login; cookie session `HttpOnly` + `SameSite=Lax`; `session.use_strict_mode` aktif.
- Pemeriksaan akses dilakukan di router (server), menu yang disembunyikan hanya tampilan.
- Logout memakai POST + token CSRF; GET ke `/auth/logout` tidak mengakhiri session.
- Role tidak pernah dibaca dari form; `registerUser()` mengunci role `user`.
- Seluruh output pengguna melewati `e()` (`htmlspecialchars`); seluruh query memakai prepared statement.

## Kendala dan Solusi (Praktikum 11)

| Kendala | Solusi |
| ------- | ------ |
| Modul memakai URL tetap `/Lab10Web/...` dan `session_start()` langsung, sedangkan project ini memakai `BASE_URL`, `url()`, `redirect()` dan `ob_start()` | Seluruh redirect/link memakai `url()`; `Auth` memanggil `redirect()` sehingga tetap aman dari "headers already sent" |
| Tabel `users` dari Praktikum 10 sudah berisi data sehingga `ADD COLUMN ... NOT NULL` gagal | Migrasi bertahap di `migrasi_praktikum11.sql`: kolom dibuat NULL, baris lama diisi `!` (tidak bisa login), lalu diubah ke NOT NULL |
| CRUD "Data User" dari Praktikum 10 menyimpan user tanpa password, padahal `password_hash` kini wajib | Form tambah user diberi field password yang di-hash; role dikunci `user` |
| Logout via link GET dapat dipicu situs lain | Logout memakai form POST + token CSRF |
| Session baru dibutuhkan untuk pesan "Anda telah keluar" setelah `session_destroy()` | Memanggil `session_start()` lagi sesudah destroy, lalu menyimpan flash message |

---

# Praktikum 12 - Integrasi API dan Web Dinamis

Project yang sama dikembangkan (tidak membuat aplikasi baru). CRUD, routing, template, login, dan session
Praktikum 10-11 tidak diubah; hanya ditambah route `artikel/api-demo`, satu link menu, dan CSS.

## Perubahan File

| File | Perubahan |
| ---- | --------- |
| `api/artikel.php` | **Baru.** Endpoint REST artikel: GET, POST, PUT, PATCH, DELETE, respons JSON murni |
| `assets/js/artikel-api.js` | **Baru.** Fetch: daftar (loading / empty / error state), POST, PUT, DELETE tanpa reload |
| `module/artikel/api-demo.php` | **Baru.** Halaman pemanggil API (daftar + form) |
| `index.php` | + route `artikel/api-demo` pada whitelist |
| `template/sidebar.php`, `template/header.php` | Menu "Demo API Artikel", teks judul |
| `assets/css/style.css` | Gaya daftar artikel dan pesan API |

Akses database memakai method publik class `Database` (`get`, `getOne`, `insert`, `update`, `delete`,
`lastInsertId`), sehingga properti `$conn` tetap `protected` (enkapsulasi terjaga).

## Dokumentasi Endpoint

Base URL: `http://localhost/Lab10Web/04_tugas_integrasi_modular/api/artikel.php`

| Method | URL | Login | Body JSON | Sukses | Gagal |
| ------ | --- | ----- | --------- | ------ | ----- |
| GET | `/api/artikel.php` | - | - | 200 daftar | 500 |
| GET | `/api/artikel.php?id=N` | - | - | 200 satu artikel | 400 id, 404 |
| POST | `/api/artikel.php` | Ya | `judul`, `isi` wajib; `kategori`, `status`, `tag` opsional | 201 | 400, 401, 403, 500 |
| PUT | `/api/artikel.php?id=N` | Ya | `judul`, `isi` wajib (mengganti seluruh data) | 200 | 400, 401, 403, 404 |
| PATCH | `/api/artikel.php?id=N` | Ya | salah satu atau lebih field | 200 | 400, 401, 403, 404 |
| DELETE | `/api/artikel.php?id=N` | Ya | - | 200 | 400, 401, 403, 404 |
| lainnya | - | - | - | - | 405 (header `Allow`) |

Nilai bawaan bila tidak dikirim: `kategori` = `Teknologi`, `status` = `draft`, `tag` = kosong.
`kategori` harus salah satu dari Teknologi/Pendidikan/Berita/Opini, `status` draft/publish,
`tag` (array atau string `"php,web"`) dari php/mysql/oop/web. Judul maks. 150 karakter.

**Request POST**
```http
POST /Lab10Web/04_tugas_integrasi_modular/api/artikel.php
Content-Type: application/json
X-CSRF-Token: <token dari halaman>

{"judul":"Belajar API","isi":"Isi artikel","kategori":"Teknologi","status":"publish","tag":["php","web"]}
```
**Response 201**
```json
{"success":true,"message":"Artikel berhasil ditambahkan","id":3,
 "data":{"id":3,"judul":"Belajar API","kategori":"Teknologi","status":"publish","tag":["php","web"],"isi":"Isi artikel","created_at":"2026-12-17 10:00:00"}}
```
**Response error** (semua error berformat sama)
```json
{"success":false,"message":"Judul wajib diisi. Isi wajib diisi.","errors":{"judul":"Judul wajib diisi.","isi":"Isi wajib diisi."}}
```

## Autentikasi dan Keamanan API

- Endpoint tulis (POST/PUT/PATCH/DELETE) memakai session login Praktikum 11 (`Auth::check()`).
  Tanpa login server membalas **401 JSON** (bukan redirect HTML).
- Karena memakai cookie session, endpoint tulis juga wajib header `X-CSRF-Token` yang sama dengan token session
  (**403** jika salah/tidak ada). Halaman `artikel/api-demo` menyisipkan token itu dan JavaScript mengirimkannya.
  Untuk uji lewat Postman: login di browser, ambil token dari atribut `data-csrf-token` pada `#artikel-api`
  (Inspect Element), lalu kirim cookie `PHPSESSID` dan header `X-CSRF-Token` tersebut.
- Validasi dilakukan di server; semua query memakai prepared statement; id divalidasi `FILTER_VALIDATE_INT` (>= 1).
- Detail exception/database hanya ke `error_log`, client menerima pesan umum (500).
- `display_errors` dimatikan pada endpoint agar warning PHP tidak merusak JSON; header `Content-Type: application/json; charset=utf-8`.
- Frontend memasang data dengan `textContent` (bukan `innerHTML`), sehingga HTML/skrip pada data tampil sebagai teks.
- Respons tidak memuat data sensitif (tabel `users`/`password_hash` tidak disentuh).

## Cara Menjalankan

1. Ikuti bagian Instalasi dan Konfigurasi Database di atas (database `latihan_oop`, tabel `artikel` dan `users`).
2. Buka `http://localhost/Lab10Web/04_tugas_integrasi_modular/api/artikel.php` : harus tampil JSON.
3. Buka `http://localhost/Lab10Web/04_tugas_integrasi_modular/artikel/api-demo` (menu "Demo API Artikel").
4. Registrasi dan login (`/auth/register`, `/auth/login`) agar dapat menambah, mengubah, dan menghapus artikel.

## Pengujian Praktikum 12

| No | Skenario | Hasil yang diharapkan |
| -- | -------- | --------------------- |
| 1 | GET endpoint artikel | 200 dan JSON daftar artikel |
| 2 | GET saat tabel kosong | `"data":[]` |
| 3 | POST tanpa judul/isi | 400 dan pesan validasi |
| 4 | POST tanpa login | 401 JSON, bukan redirect |
| 5 | POST valid setelah login | 201 dan data tersimpan (cek phpMyAdmin) |
| 6 | Method tidak didukung (mis. OPTIONS) | 405 + header `Allow` |
| 7 | Database tidak tersedia (MySQL dimatikan) | 500 dengan pesan umum |
| 8 | Fetch gagal jaringan | Pesan "Gagal memuat data: ..." tampil di halaman |
| 9 | Data berisi `<script>` / `<img onerror>` | Tampil sebagai teks, tidak dieksekusi |
| 10 | Pengayaan: PUT, PATCH, DELETE, id tidak valid / tidak ada | 200 / 400 / 404 |
| 11 | CRUD dan login Praktikum 10-11 | Tetap berjalan |

Skenario 1-6, 9, 10 dan tampilan halaman demo diuji otomatis di lingkungan PHP 8.3 dengan class `Database`
tiruan (tanpa MySQL). Skenario 5 (data tersimpan di MySQL) dan 7 (MySQL mati) perlu dicek ulang di XAMPP/Laragon
dan di-screenshot ke folder `screenshots/` (JSON endpoint, tab Network, hasil GET/POST, uji tanpa login,
phpMyAdmin, penolakan input tidak valid).

## Kendala dan Solusi (Praktikum 12)

| Kendala | Solusi |
| ------- | ------ |
| Modul memakai `$db->conn`, padahal `$conn` bersifat `protected` | Memakai method publik `get/getOne/insert/update/delete` pada class `Database` |
| Kolom `kategori` dan `status` bersifat NOT NULL, sedangkan contoh POST hanya mengirim `judul` dan `isi` | Kedua field opsional dengan nilai bawaan yang divalidasi terhadap daftar sah |
| Path `/Lab10Web/api/...` pada contoh modul tidak cocok dengan lokasi project (`/04_tugas_integrasi_modular`) | URL API dihitung dengan `url()` dan dikirim ke JavaScript lewat atribut `data-api-url` |
| Endpoint berdiri sendiri (di luar `index.php`) tidak memiliki `session_start()` dan redirect login akan merusak JSON | Session dimulai dengan pengaturan cookie yang sama; tanpa login dibalas 401 JSON |
| Session cookie membuat POST rentan CSRF | Header `X-CSRF-Token` diverifikasi dengan `verifyCsrfToken()` |

Jawaban pertanyaan pemahaman ada di `JAWABAN_PEMAHAMAN_P12.md`.
