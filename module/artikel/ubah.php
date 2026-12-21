<?php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$artikel = $id ? $db->getArticleById($id) : null;
if (!$artikel) {
    http_response_code(404);
    echo "<h2>404 - Artikel tidak ditemukan</h2>";
    return;
}
$form = new Form("", "Simpan", $baseUrl . "/artikel/index");
$form->addField("csrf", "", "hidden", [], ["value" => $_SESSION["csrf_token"]]);
$form->addField("judul", "Judul", "text", [], ["required" => true, "maxlength" => 150]);
$form->addField("isi", "Isi", "textarea", [], ["required" => true]);
$form->setValues($artikel + ["csrf" => $_SESSION["csrf_token"]]);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");
    if ($judul !== "" && $isi !== "" && strlen($judul) <= 150) {
        $db->updateArticle($id, $judul, $isi);
        setFlash("success", "Artikel berhasil diubah.");
        redirect($baseUrl . "/artikel/index");
    }
    $form->setValues($_POST);
    echo '<div class="alert error">Judul (maks. 150 karakter) dan isi wajib diisi.</div>';
}
?>
<h2>Ubah Artikel</h2>
<?php $form->displayForm(); ?>
