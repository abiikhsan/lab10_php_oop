<?php
require_once __DIR__ . "/helper.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$barang = $id ? $db->getBarang($id) : null;

if (!$barang) {
    http_response_code(404);
    echo "<h2>404 - Data barang tidak ditemukan</h2>";
    echo '<p><a href="' . e($baseUrl) . '/barang/index">Kembali ke Daftar Barang</a></p>';
    return;
}

$form = buatFormBarang("Simpan Perubahan", $baseUrl . "/barang/index");
$form->setValues($barang); // isi form dengan data lama

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$data, $errors] = validasiBarang($_POST, $_FILES);

    if (empty($errors)) {
        $gambarBaru = simpanGambar($_FILES["file_gambar"] ?? []);
        $data["gambar"] = $gambarBaru;
        $db->updateBarang($id, $data);
        if ($gambarBaru) hapusGambar($barang["gambar"]); // buang gambar lama
        setFlash("success", "Data barang berhasil diubah.");
        redirect($baseUrl . "/barang/index");
    }
    $form->setValues($_POST);
    $form->setErrors($errors);
}
?>
<h2>Ubah Barang</h2>
<?php if (!empty($barang["gambar"])): ?>
<p>Gambar saat ini:<br><img src="<?= e($baseUrl . "/" . $barang["gambar"]) ?>" alt="" width="90"></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
