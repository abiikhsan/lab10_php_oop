<?php
// Latihan Pengayaan A - Class Produk
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode  = $kode;
        $this->nama  = $nama;
        $this->harga = $harga;
        $this->stok  = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) $this->harga = $hargaBaru;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) $this->stok += $jumlah;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . (int)$this->stok . "<br>";
    }
}

$p = new Produk("BRG-001", "Keyboard Mechanical", 450000, 10);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Class Produk</title><link rel="stylesheet" href="../style.css"></head>
<body><div class="wrap">
<h2>Pengayaan A &mdash; Class Produk</h2>
<h3>Data awal</h3><?php $p->tampilkanInfo(); ?>
<?php $p->ubahHarga(475000); $p->tambahStok(15); ?>
<h3>Setelah ubahHarga(475000) dan tambahStok(15)</h3><?php $p->tampilkanInfo(); ?>
</div></body></html>
