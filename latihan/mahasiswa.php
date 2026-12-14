<?php
// Latihan 1 - Class dan Object
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }
}

$m1 = new Mahasiswa("312510270", "Abi Ikhsan Maulana", "Teknik Informatika");
$m2 = new Mahasiswa("312510271", "Budi Santoso", "Sistem Informasi");
$m3 = new Mahasiswa("312510272", "Citra Lestari", "Teknik Industri");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Mahasiswa</title><link rel="stylesheet" href="../style.css"></head>
<body><div class="wrap">
<h2>Latihan 1 &mdash; Class Mahasiswa</h2>
<h3>Mahasiswa 1</h3><?php $m1->tampilkanData(); ?>
<h3>Mahasiswa 2</h3><?php $m2->tampilkanData(); ?>
<h3>Mahasiswa 3</h3><?php $m3->tampilkanData(); ?>

<h3>Bukti object independen: ubah program studi Mahasiswa 2</h3>
<?php $m2->ubahProgramStudi("Teknik Informatika"); ?>
<p><strong>Mahasiswa 1 (tidak berubah):</strong><br><?php $m1->tampilkanData(); ?></p>
<p><strong>Mahasiswa 2 (berubah):</strong><br><?php $m2->tampilkanData(); ?></p>
<p><strong>Mahasiswa 3 (tidak berubah):</strong><br><?php $m3->tampilkanData(); ?></p>
</div></body></html>
