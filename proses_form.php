<?php
// Memproses data dari form_input.php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}
$e = fn($v) => htmlspecialchars(is_array($v) ? implode(", ", $v) : (string)$v, ENT_QUOTES, "UTF-8");
$label = ["nama" => "Nama", "email" => "Email", "tgl_lahir" => "Tanggal Lahir", "jenis_kelamin" => "Jenis Kelamin",
          "agama" => "Agama", "hobi" => "Hobi", "alamat" => "Alamat"]; // password sengaja tidak ditampilkan
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Hasil Form</title><link rel="stylesheet" href="style.css"></head>
<body><div class="wrap">
<h2>Data yang diterima</h2>
<table>
<?php foreach ($label as $k => $l): ?>
    <tr><th><?= $l ?></th><td><?= $e($_POST[$k] ?? "-") ?></td></tr>
<?php endforeach; ?>
</table>
<p><a href="form_input.php">Kembali ke form</a></p>
</div></body></html>
