<?php
// Latihan 3 - uji koneksi class Database
require_once __DIR__ . '/../class/Database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tes Koneksi Database</title><link rel="stylesheet" href="../style.css"></head>
<body><div class="wrap">
<h2>Uji Koneksi Class Database</h2>
<?php
try {
    $db = new Database();
    echo '<div class="alert success">Koneksi database berhasil.</div>';
    $users  = $db->getAllUsers();
    $barang = $db->getAllBarang();
    echo "<p>Jumlah data tabel <code>users</code>: <strong>" . count($users) . "</strong></p>";
    echo "<p>Jumlah data tabel <code>data_barang</code>: <strong>" . count($barang) . "</strong></p>";
} catch (RuntimeException $e) {
    echo '<div class="alert error">' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>
</div></body></html>
