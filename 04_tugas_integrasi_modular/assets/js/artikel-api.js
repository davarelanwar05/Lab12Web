/**
 * Praktikum 12 - Fetch API (AJAX) untuk api/artikel.php.
 * Konfigurasi (URL API, token CSRF, status login) dibaca dari atribut data-* pada
 * #artikel-api, sehingga tidak ada path /Lab10Web yang ditulis keras di sini.
 * Semua teks dari server dipasang lewat textContent, bukan innerHTML (aman dari XSS).
 */
document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('artikel-api');
    if (!root) return;

    const API_URL = root.dataset.apiUrl;
    const CSRF_TOKEN = root.dataset.csrfToken;
    const SUDAH_LOGIN = root.dataset.loggedIn === '1';

    const container = document.getElementById('daftar-artikel');
    const form = document.getElementById('form-artikel');
    const pesan = document.getElementById('pesan-api');
    const tombolSimpan = document.getElementById('btn-simpan');
    const tombolBatal = document.getElementById('btn-batal');
    const judulForm = document.getElementById('judul-form');

    let daftar = [];          // cache hasil GET, dipakai saat Edit
    let sedangEdit = null;    // id artikel yang sedang diedit (null = mode tambah)

    function tampilPesan(teks, sukses) {
        pesan.textContent = teks;
        pesan.className = teks ? (sukses ? 'alert-success' : 'alert-error') : '';
    }

    /** Fetch + parse JSON. Memeriksa response.ok dan field success sebelum data dipakai. */
    async function kirim(method, url, body) {
        const headers = { Accept: 'application/json' };
        const opsi = { method, headers, credentials: 'same-origin' };
        if (body !== undefined) {
            headers['Content-Type'] = 'application/json';
            opsi.body = JSON.stringify(body);
        }
        if (method !== 'GET') {
            headers['X-CSRF-Token'] = CSRF_TOKEN;
        }

        const response = await fetch(url, opsi);
        let hasil = null;
        try {
            hasil = await response.json();
        } catch (e) {
            /* respons bukan JSON (mis. halaman error server) */
        }
        if (!response.ok || !hasil || hasil.success !== true) {
            throw new Error((hasil && hasil.message) || `HTTP ${response.status}`);
        }
        return hasil;
    }

    function buatTombol(label, handler) {
        const b = document.createElement('button');
        b.type = 'button';
        b.textContent = label;
        b.addEventListener('click', handler);
        return b;
    }

    function buatItem(artikel) {
        const item = document.createElement('article');
        item.className = 'artikel-item';

        const judul = document.createElement('h3');
        judul.textContent = artikel.judul;

        const meta = document.createElement('p');
        meta.className = 'artikel-meta';
        const status = document.createElement('span');
        status.className = 'badge badge-' + (artikel.status === 'publish' ? 'publish' : 'draft');
        status.textContent = artikel.status;
        meta.append(
            status,
            ' ' + artikel.kategori,
            artikel.tag.length ? ' · ' + artikel.tag.join(', ') : '',
            ' · ' + artikel.created_at
        );

        const isi = document.createElement('p');
        isi.textContent = artikel.isi;

        item.append(judul, meta, isi);

        if (SUDAH_LOGIN) {
            item.append(
                buatTombol('Edit', () => mulaiEdit(artikel.id)),
                ' ',
                buatTombol('Hapus', () => hapusArtikel(artikel))
            );
        }
        return item;
    }

    /** GET: loading, empty, dan error state ditangani di sini. */
    async function loadArtikel() {
        container.textContent = 'Memuat data...';
        try {
            const hasil = await kirim('GET', API_URL);
            daftar = hasil.data;

            container.replaceChildren();
            if (daftar.length === 0) {
                container.textContent = 'Belum ada artikel.';
                return;
            }
            daftar.forEach((artikel) => container.appendChild(buatItem(artikel)));
        } catch (error) {
            container.textContent = 'Gagal memuat data: ' + error.message;
            console.error(error);
        }
    }

    function resetForm() {
        form.reset();
        sedangEdit = null;
        judulForm.textContent = 'Tambah Artikel (POST)';
        tombolSimpan.textContent = 'Simpan Artikel';
        tombolBatal.hidden = true;
    }

    function mulaiEdit(id) {
        const artikel = daftar.find((a) => a.id === id);
        if (!artikel) return;
        sedangEdit = id;
        form.elements.judul.value = artikel.judul;
        form.elements.isi.value = artikel.isi;
        form.elements.kategori.value = artikel.kategori;
        form.elements.status.value = artikel.status;
        form.querySelectorAll('input[name="tag"]').forEach((cb) => {
            cb.checked = artikel.tag.includes(cb.value);
        });
        judulForm.textContent = 'Ubah Artikel #' + id + ' (PUT)';
        tombolSimpan.textContent = 'Perbarui Artikel';
        tombolBatal.hidden = false;
        tampilPesan('', true);
        form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    async function hapusArtikel(artikel) {
        if (!confirm('Hapus artikel "' + artikel.judul + '"?')) return;
        try {
            const hasil = await kirim('DELETE', API_URL + '?id=' + encodeURIComponent(artikel.id));
            if (sedangEdit === artikel.id) resetForm();
            tampilPesan(hasil.message, true);
            await loadArtikel();
        } catch (error) {
            tampilPesan('Gagal: ' + error.message, false);
        }
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const payload = {
            judul: form.elements.judul.value.trim(),
            isi: form.elements.isi.value.trim(),
            kategori: form.elements.kategori.value,
            status: form.elements.status.value,
            tag: Array.from(form.querySelectorAll('input[name="tag"]:checked')).map((cb) => cb.value),
        };

        const mode = sedangEdit === null ? 'POST' : 'PUT';
        const url = sedangEdit === null ? API_URL : API_URL + '?id=' + encodeURIComponent(sedangEdit);

        tampilPesan('Mengirim data...', true);
        tombolSimpan.disabled = true;
        try {
            const hasil = await kirim(mode, url, payload);
            resetForm();
            tampilPesan(hasil.message, true);
            await loadArtikel();
        } catch (error) {
            tampilPesan('Gagal: ' + error.message, false);
        } finally {
            tombolSimpan.disabled = false;
        }
    });

    tombolBatal.addEventListener('click', () => {
        resetForm();
        tampilPesan('', true);
    });

    loadArtikel();
});
