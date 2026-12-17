# Jawaban Pertanyaan Pemahaman - Praktikum 12

1. **API vs REST API.** API adalah antarmuka agar dua perangkat lunak dapat berkomunikasi. REST API adalah gaya perancangan API yang berbasis *resource* (mis. `/api/artikel`) dan memakai method HTTP (GET, POST, PUT, DELETE) serta status HTTP untuk menyatakan operasi dan hasilnya.
2. **Fungsi endpoint.** Alamat (URL + method) yang menerima request untuk satu resource, mis. `GET /api/artikel.php` untuk membaca daftar artikel.
3. **GET, POST, PUT/PATCH, DELETE.** GET membaca data (tanpa mengubah). POST membuat data baru. PUT mengganti seluruh resource, PATCH mengubah sebagian field saja. DELETE menghapus resource.
4. **Mengapa JSON.** Berupa teks yang ringan, mudah dibaca manusia, independen bahasa, dan dapat langsung diubah menjadi objek di JavaScript (`response.json()`) maupun PHP (`json_decode`).
5. **Body JSON vs form-urlencoded.** Form-urlencoded berbentuk `judul=a&isi=b` (pasangan datar, dibaca PHP lewat `$_POST`). Body JSON (`{"judul":"a","tag":["php"]}`) dapat berisi struktur bersarang/array dan dibaca lewat `php://input` + `json_decode`; header `Content-Type: application/json`.
6. **Mengapa `response.ok` diperiksa.** `fetch()` hanya gagal untuk error jaringan; status 4xx/5xx tetap dianggap berhasil. Tanpa memeriksa `response.ok`, pesan error server akan diproses seolah data valid.
7. **`JSON.stringify()` dan `response.json()`.** `JSON.stringify()` mengubah objek JavaScript menjadi string JSON untuk dikirim sebagai body. `response.json()` membaca body respons dan mengubahnya menjadi objek JavaScript (mengembalikan Promise).
8. **Mengapa POST divalidasi di server.** Validasi JavaScript dapat dilewati (DevTools, Postman, curl). Hanya validasi di server yang menjamin data aman dan benar sebelum masuk database.
9. **CSRF pada API cookie session.** Browser mengirim cookie session otomatis, termasuk dari situs lain, sehingga situs jahat dapat memicu request atas nama pengguna yang sedang login. Karena itu endpoint tulis memerlukan token CSRF (header `X-CSRF-Token`) yang tidak dapat dibaca situs lain.
10. **401, 403, 404, 500.** 401: belum terautentikasi (belum login). 403: sudah dikenali tetapi tidak diizinkan (mis. token CSRF salah atau role tidak sesuai). 404: resource tidak ditemukan. 500: kesalahan di sisi server.
