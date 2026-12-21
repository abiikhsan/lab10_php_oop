<?php
require_once __DIR__ . "/helper.php";

// Penghapusan hanya lewat POST (tidak boleh lewat link/GET)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect($baseUrl . "/barang/index");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$barang = $id ? $db->getBarang($id) : null;

if ($barang && $db->deleteBarang($id)) {
    hapusGambar($barang["gambar"]);
    setFlash("success", "Data barang berhasil dihapus.");
} else {
    setFlash("error", "Data barang tidak ditemukan atau gagal dihapus.");
}
redirect($baseUrl . "/barang/index");
