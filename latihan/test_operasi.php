<?php
// Uji operasi tambah, baca, ubah, hapus pada tabel artikel (data uji dihapus lagi)
require_once __DIR__ . "/../class/Database.php";
header("Content-Type: text/plain; charset=utf-8");
try {
    $db = new Database();
    $id = $db->insertArticle("Data uji", "Isi uji");
    echo "Tambah : " . ($id ? "OK" : "GAGAL") . "\n";
    echo "Baca   : " . ($db->getArticleById($id) ? "OK" : "GAGAL") . "\n";
    $db->updateArticle($id, "Data uji (ubah)", "Isi baru");
    echo "Ubah   : " . ($db->getArticleById($id)["isi"] === "Isi baru" ? "OK" : "GAGAL") . "\n";
    echo "Hapus  : " . ($db->deleteArticle($id) ? "OK" : "GAGAL") . "\n";
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "Operasi gagal. Periksa database.";
}
