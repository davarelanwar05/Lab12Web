<?php
/**
 * Praktikum 12 - halaman pemanggil API (Fetch/AJAX).
 * Halaman publik: daftar artikel dimuat lewat GET; form simpan memakai POST/PUT dan
 * baru berhasil jika pengguna sudah login (server membalas 401 jika belum).
 */
require_once __DIR__ . "/_form.php";
$opsi = artikelOpsi();
?>
<section class="content" id="artikel-api"
         data-api-url="<?= e(url('api/artikel.php')) ?>"
         data-csrf-token="<?= e(getCsrfToken()) ?>"
         data-logged-in="<?= isLoggedIn() ? '1' : '0' ?>">

    <h2>Daftar Artikel dari API</h2>
    <p><small>Data diambil dengan <code>fetch()</code> dari <code>api/artikel.php</code> tanpa memuat ulang halaman.</small></p>
    <div id="daftar-artikel" aria-live="polite">
        Data akan dimuat...
    </div>

    <h3 id="judul-form">Tambah Artikel (POST)</h3>
    <?php if (!isLoggedIn()): ?>
        <p><small>Anda belum login, pengiriman akan ditolak server (401).
            <a href="<?= e(url('auth/login')) ?>">Login</a> terlebih dahulu.</small></p>
    <?php endif; ?>

    <form id="form-artikel">
        <table class="form-table">
            <tr>
                <td class="form-label"><label for="judul">Judul</label></td>
                <td><input type="text" id="judul" name="judul" maxlength="150" required></td>
            </tr>
            <tr>
                <td class="form-label"><label for="kategori">Kategori</label></td>
                <td>
                    <select id="kategori" name="kategori">
                        <?php foreach ($opsi["kategori"] as $nilai => $label): ?>
                            <option value="<?= e($nilai) ?>"><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="form-label"><label for="status">Status</label></td>
                <td>
                    <select id="status" name="status">
                        <?php foreach ($opsi["status"] as $nilai => $label): ?>
                            <option value="<?= e($nilai) ?>"><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="form-label">Tag</td>
                <td>
                    <?php foreach ($opsi["tag"] as $nilai => $label): ?>
                        <label class="opt"><input type="checkbox" name="tag" value="<?= e($nilai) ?>"> <?= e($label) ?></label>
                    <?php endforeach; ?>
                </td>
            </tr>
            <tr>
                <td class="form-label"><label for="isi">Isi</label></td>
                <td><textarea id="isi" name="isi" rows="5" required></textarea></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" id="btn-simpan">Simpan Artikel</button>
                    <button type="button" id="btn-batal" hidden>Batal</button>
                </td>
            </tr>
        </table>
    </form>
    <p id="pesan-api" aria-live="polite"></p>
</section>
<script src="<?= e(BASE_URL) ?>/assets/js/artikel-api.js" defer></script>
