<?php
// Latihan 1 - Class dan Object: class Mahasiswa
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$m1 = new Mahasiswa("312510384", "Davarel Radivan Anwar", "Teknik Informatika");
$m2 = new Mahasiswa("312510001", "Siti Aminah", "Sistem Informasi");
$m3 = new Mahasiswa("312510002", "Budi Santoso", "Teknik Industri");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Mahasiswa</title></head>
<body>
<h2>Latihan 1 - Class Mahasiswa</h2>

<h3>Kondisi awal</h3>
<?php foreach ([$m1, $m2, $m3] as $m) { $m->tampilkanData(); echo "<hr>"; } ?>

<h3>Setelah $m2->ubahProgramStudi("Teknik Informatika")</h3>
<?php
$m2->ubahProgramStudi("Teknik Informatika");
foreach ([$m1, $m2, $m3] as $m) { $m->tampilkanData(); echo "<hr>"; }
?>
<p>Hanya object <code>$m2</code> yang berubah, sedangkan <code>$m1</code> dan <code>$m3</code> tetap.
Ini membuktikan setiap object bersifat independen.</p>
</body>
</html>
