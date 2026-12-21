<?php
require_once __DIR__ . "/helper.php";

$form = buatFormBarang("Simpan", $baseUrl . "/barang/index");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$data, $errors] = validasiBarang($_POST, $_FILES);

    if (empty($errors)) {
        $data["gambar"] = simpanGambar($_FILES["file_gambar"] ?? []);
        $db->insertBarang($data);
        setFlash("success", "Data barang berhasil ditambahkan.");
        redirect($baseUrl . "/barang/index");
    }
    // validasi gagal: tampilkan error & pertahankan input
    $form->setValues($_POST);
    $form->setErrors($errors);
}
?>
<h2>Tambah Barang</h2>
<?php $form->displayForm(); ?>
