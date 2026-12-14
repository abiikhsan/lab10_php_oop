<?php
// Latihan 2 - Pengembangan Form (semua tipe field + required + nilai default + tampil ulang POST)
require_once __DIR__ . '/../class/Form.php';

$form = new Form("", "Simpan Data");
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

$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
$diterima = ($_SERVER["REQUEST_METHOD"] === "POST");
if ($diterima) {
    $form->setValues($_POST);   // isi ulang form dengan input terakhir
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title><link rel="stylesheet" href="../style.css"></head>
<body><div class="wrap">
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>

<?php if ($diterima): ?>
<hr>
<h3>Data yang diterima (sudah di-escape)</h3>
<table>
    <tr><th>Field</th><th>Nilai</th></tr>
    <tr><td>Nama</td><td><?= $e($_POST["nama"] ?? "") ?></td></tr>
    <tr><td>Email</td><td><?= $e($_POST["email"] ?? "") ?></td></tr>
    <tr><td>Password</td><td><?= str_repeat("*", strlen($_POST["pass"] ?? "")) ?> (tidak ditampilkan)</td></tr>
    <tr><td>Tanggal Lahir</td><td><?= $e($_POST["tgl_lahir"] ?? "") ?></td></tr>
    <tr><td>Jenis Kelamin</td><td><?= $e($_POST["jenis_kelamin"] ?? "") ?></td></tr>
    <tr><td>Agama</td><td><?= $e($_POST["agama"] ?? "") ?></td></tr>
    <tr><td>Hobi</td><td><?= $e(implode(", ", $_POST["hobi"] ?? [])) ?></td></tr>
    <tr><td>Alamat</td><td><?= nl2br($e($_POST["alamat"] ?? "")) ?></td></tr>
</table>
<?php endif; ?>
</div></body></html>
