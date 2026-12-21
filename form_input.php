<?php
// Latihan 2 - Pengembangan Form (semua tipe field + required + nilai default + tampil ulang POST)
require_once __DIR__ . '/class/Form.php';

$form = new Form("proses_form.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true, "placeholder" => "Nama sesuai KTP"]);
$form->addField("email", "Email", "text", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], ["required" => true]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha"
], ["value" => "Islam"]);                                   // nilai default select
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["value" => "Cikarang, Bekasi"]); // default textarea

?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title><link rel="stylesheet" href="style.css"></head>
<body><div class="wrap">
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>

</div></body></html>
