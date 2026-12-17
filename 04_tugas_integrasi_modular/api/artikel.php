<?php
/**
 * Praktikum 12 - REST API artikel (JSON murni, terpisah dari template HTML).
 *
 *   GET    api/artikel.php          daftar artikel                 (publik)
 *   GET    api/artikel.php?id=N     satu artikel                   (publik)
 *   POST   api/artikel.php          buat artikel                   (login + CSRF)
 *   PUT    api/artikel.php?id=N     ganti seluruh artikel          (login + CSRF)
 *   PATCH  api/artikel.php?id=N     ubah sebagian field            (login + CSRF)
 *   DELETE api/artikel.php?id=N     hapus artikel                  (login + CSRF)
 *
 * Akses database lewat method publik class Database (get/getOne/insert/update/delete),
 * bukan properti $conn yang protected, sehingga enkapsulasi class tetap terjaga.
 * Semua query memakai prepared statement di dalam class Database.
 */

// Warning/notice PHP tidak boleh ikut tercetak karena akan merusak JSON.
ini_set('display_errors', '0');

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';
require_once __DIR__ . '/../helpers/functions.php';  // verifyCsrfToken()
require_once __DIR__ . '/../module/artikel/_form.php'; // artikelOpsi(): daftar kategori/status/tag yang sah

const API_BATAS_BODY  = 65536; // byte
const API_BATAS_JUDUL = 150;
const API_BATAS_ISI   = 20000; // karakter

/** Mengirim respons JSON lalu menghentikan skrip. */
function kirimJson(int $status, array $payload): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function kirimError(int $status, string $pesan, array $errors = []): never
{
    $payload = ['success' => false, 'message' => $pesan];
    if ($errors) {
        $payload['errors'] = $errors;
    }
    kirimJson($status, $payload);
}

/** Session memakai pengaturan cookie yang sama dengan index.php (Praktikum 11). */
function mulaiSessionApi(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

/** Endpoint tulis: wajib login (401) dan wajib token CSRF di header X-CSRF-Token (403). */
function wajibLoginDanCsrf(): void
{
    // Tanpa cookie session, pengunjung pasti belum login: jangan buat session baru.
    if (!isset($_COOKIE[session_name()])) {
        kirimError(401, 'Silakan login terlebih dahulu');
    }
    mulaiSessionApi();
    if (!Auth::check()) {
        kirimError(401, 'Silakan login terlebih dahulu');
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
    if (!verifyCsrfToken(is_string($token) ? $token : null)) {
        kirimError(403, 'Token keamanan tidak valid');
    }
}

/** Mengembalikan id dari query string, null jika tidak dikirim, atau 400 jika tidak valid. */
function ambilId(): ?int
{
    if (!isset($_GET['id'])) {
        return null;
    }
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        kirimError(400, 'ID tidak valid');
    }
    return $id;
}

function wajibId(): int
{
    return ambilId() ?? kirimError(400, 'ID tidak valid');
}

/** Membaca dan memvalidasi body JSON. */
function bacaBodyJson(): array
{
    $raw = file_get_contents('php://input', false, null, 0, API_BATAS_BODY + 1);
    if ($raw === false || trim($raw) === '') {
        kirimError(400, 'Body JSON wajib dikirim');
    }
    if (strlen($raw) > API_BATAS_BODY) {
        kirimError(413, 'Body terlalu besar');
    }
    $data = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data) || ($data !== [] && array_is_list($data))) {
        kirimError(400, 'Body harus berupa objek JSON yang valid');
    }
    return $data;
}

/**
 * Validasi di server. $parsial = true untuk PATCH (hanya field yang dikirim yang diperiksa).
 * @return array [data untuk database, daftar error per field]
 */
function validasiArtikel(array $in, bool $parsial): array
{
    $opsi = artikelOpsi();
    $data = [];
    $err = [];

    if (!$parsial || array_key_exists('judul', $in)) {
        $judul = $in['judul'] ?? '';
        if (!is_string($judul) || trim($judul) === '') {
            $err['judul'] = 'Judul wajib diisi.';
        } elseif (mb_strlen(trim($judul)) > API_BATAS_JUDUL) {
            $err['judul'] = 'Judul maksimal ' . API_BATAS_JUDUL . ' karakter.';
        } else {
            $data['judul'] = trim($judul);
        }
    }

    if (!$parsial || array_key_exists('isi', $in)) {
        $isi = $in['isi'] ?? '';
        if (!is_string($isi) || trim($isi) === '') {
            $err['isi'] = 'Isi wajib diisi.';
        } elseif (mb_strlen(trim($isi)) > API_BATAS_ISI) {
            $err['isi'] = 'Isi maksimal ' . API_BATAS_ISI . ' karakter.';
        } else {
            $data['isi'] = trim($isi);
        }
    }

    // Kolom kategori & status NOT NULL: bila tidak dikirim saat POST/PUT, pakai nilai bawaan.
    foreach (['kategori' => array_key_first($opsi['kategori']), 'status' => 'draft'] as $kolom => $bawaan) {
        if (array_key_exists($kolom, $in)) {
            if (is_string($in[$kolom]) && array_key_exists($in[$kolom], $opsi[$kolom])) {
                $data[$kolom] = $in[$kolom];
            } else {
                $err[$kolom] = ucfirst($kolom) . ' tidak valid.';
            }
        } elseif (!$parsial) {
            $data[$kolom] = $bawaan;
        }
    }

    // Tag boleh berupa array ["php","web"] atau string "php,web"; hanya tag yang sah yang disimpan.
    if (array_key_exists('tag', $in)) {
        $tag = $in['tag'];
        if (is_string($tag)) {
            $tag = $tag === '' ? [] : explode(',', $tag);
        }
        if (!is_array($tag)) {
            $err['tag'] = 'Tag harus berupa array atau string.';
        } else {
            $bersih = [];
            foreach ($tag as $t) {
                $t = is_string($t) ? trim($t) : '';
                if (array_key_exists($t, $opsi['tag'])) {
                    $bersih[] = $t;
                }
            }
            $data['tag'] = implode(',', array_unique($bersih));
        }
    } elseif (!$parsial) {
        $data['tag'] = '';
    }

    if ($parsial && !$err && !$data) {
        $err['body'] = 'Tidak ada field yang diubah.';
    }
    return [$data, $err];
}

function validasiAtauGagal(array $in, bool $parsial): array
{
    [$data, $err] = validasiArtikel($in, $parsial);
    if ($err) {
        kirimError(400, implode(' ', $err), $err);
    }
    return $data;
}

/** Bentuk artikel pada respons: tipe data jelas, tag berupa array. */
function bentukArtikel(array $row): array
{
    return [
        'id'         => (int)$row['id'],
        'judul'      => $row['judul'],
        'kategori'   => $row['kategori'],
        'status'     => $row['status'],
        'tag'        => $row['tag'] === '' ? [] : explode(',', $row['tag']),
        'isi'        => $row['isi'],
        'created_at' => $row['created_at'],
    ];
}

/* ---------------------------- Alur utama ---------------------------- */

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$diizinkan = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

if (!in_array($method, $diizinkan, true)) {
    header('Allow: ' . implode(', ', $diizinkan));
    kirimError(405, 'Method tidak diizinkan');
}

if ($method !== 'GET') {
    wajibLoginDanCsrf();
}

try {
    switch ($method) {
        case 'GET':
            $id = ambilId();
            $db = new Database();
            if ($id === null) {
                $rows = $db->get('artikel', [], 'id DESC');
                kirimJson(200, ['success' => true, 'data' => array_map('bentukArtikel', $rows)]);
            }
            $row = $db->getOne('artikel', ['id' => $id]);
            if (!$row) {
                kirimError(404, 'Artikel tidak ditemukan');
            }
            kirimJson(200, ['success' => true, 'data' => bentukArtikel($row)]);

        case 'POST':
            $data = validasiAtauGagal(bacaBodyJson(), false);
            $db = new Database();
            $db->insert('artikel', $data);
            $baru = $db->getOne('artikel', ['id' => $db->lastInsertId()]);
            kirimJson(201, [
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id'      => (int)$db->lastInsertId(),
                'data'    => $baru ? bentukArtikel($baru) : null,
            ]);

        case 'PUT':
        case 'PATCH':
            $id = wajibId();
            $data = validasiAtauGagal(bacaBodyJson(), $method === 'PATCH');
            $db = new Database();
            if (!$db->getOne('artikel', ['id' => $id])) {
                kirimError(404, 'Artikel tidak ditemukan');
            }
            $db->update('artikel', $data, ['id' => $id]);
            kirimJson(200, [
                'success' => true,
                'message' => 'Artikel berhasil diperbarui',
                'data'    => bentukArtikel($db->getOne('artikel', ['id' => $id])),
            ]);

        case 'DELETE':
            $id = wajibId();
            $db = new Database();
            if (!$db->delete('artikel', ['id' => $id])) { // false jika tidak ada baris terpengaruh
                kirimError(404, 'Artikel tidak ditemukan');
            }
            kirimJson(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }
} catch (Throwable $e) {
    // Detail error hanya masuk log server, tidak dikirim ke client.
    error_log($e->getMessage());
    kirimError(500, 'Terjadi kesalahan pada server');
}
