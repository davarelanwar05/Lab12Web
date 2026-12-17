# Jawaban Pertanyaan Pemahaman - Praktikum 11

1. **Autentikasi vs otorisasi.** Autentikasi memastikan *siapa* pengguna (email + password). Otorisasi menentukan *apa yang boleh* dilakukan pengguna itu (mis. hanya admin boleh membuka `admin/kelola`).
2. **Mengapa password tidak disimpan sebagai teks biasa.** Jika database bocor, semua password langsung terbaca dan dapat dicoba di layanan lain. Hash bersifat satu arah sehingga password asli tidak dapat dipulihkan langsung.
3. **`password_hash()` vs `password_verify()`.** `password_hash()` membuat hash (dengan salt acak) saat registrasi untuk disimpan. `password_verify()` membandingkan password yang diketik dengan hash tersimpan saat login.
4. **Fungsi `session_start()`.** Memulai/melanjutkan session berdasarkan session ID di cookie sehingga `$_SESSION` tersedia. Harus sebelum output karena ia mengirim header cookie; header tidak bisa dikirim setelah ada output ("headers already sent").
5. **`session_regenerate_id(true)` setelah login.** Mengganti session ID agar serangan *session fixation* (ID yang sudah diketahui penyerang) tidak berlaku; `true` menghapus session lama.
6. **Data layak di session.** Data identitas ringan yang dibutuhkan antar-request: id, nama, email, role. Jangan simpan password atau `password_hash`.
7. **Mengapa dashboard diperiksa di server.** Kode di browser dapat dimanipulasi dan URL dapat diketik langsung. Hanya pemeriksaan server (`Auth::requireLogin()` di router) yang dapat dipercaya.
8. **Menyembunyikan menu vs membatasi route.** Menyembunyikan menu hanya mengubah tampilan; pengguna tetap dapat membuka URL-nya. Membatasi route menolak permintaan itu sendiri (redirect/403).
9. **Mengapa role tidak boleh dipilih saat registrasi publik.** Siapa pun dapat mengirim `role=admin` dan menjadi admin (eskalasi hak akses). Role ditetapkan server (`user`) dan diubah hanya lewat database oleh pengelola.
10. **Alur login hingga dashboard.** Browser POST email+password (+token CSRF) → server memvalidasi CSRF → `findUserByEmail()` → `password_verify()` → bila cocok `session_regenerate_id(true)` dan isi `$_SESSION['user']` → redirect ke `dashboard/index` → router memanggil `Auth::requireLogin()` yang lolos karena session ada → modul dashboard menampilkan data dari `Auth::user()`.
