<?php
$form = new Form("", "Simpan", $baseUrl . "/artikel/index");
$form->addField("csrf", "", "hidden", [], ["value" => $_SESSION["csrf_token"]]);
$form->addField("judul", "Judul", "text", [], ["required" => true, "maxlength" => 150]);
$form->addField("isi", "Isi", "textarea", [], ["required" => true]);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    if ($judul !== "" && $isi !== "" && strlen($judul) <= 150) {
        $db->insertArticle($judul, $isi);
        setFlash("success", "Artikel berhasil ditambahkan.");
        redirect($baseUrl . "/artikel/index");
    }
    $form->setValues($_POST);
    echo '<div class="alert error">Judul (maks. 150 karakter) dan isi wajib diisi.</div>';
}
?>
<h2>Tambah Artikel</h2>
<?php $form->displayForm(); ?>
