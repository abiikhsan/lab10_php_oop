<?php
// Integrasi class Form + class Database (tabel users)
require_once __DIR__ . '/../class/Form.php';
require_once __DIR__ . '/../class/Database.php';

$pesan = ""; $tipe = "success";
try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["hapus_id"])) {                       // hapus (prepared statement)
            $id = filter_var($_POST["hapus_id"], FILTER_VALIDATE_INT);
            $pesan = ($id && $db->deleteUser($id)) ? "Data berhasil dihapus." : "Data gagal dihapus.";
        } else {                                                // simpan
            $nama  = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");
<<<<<<< HEAD
            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid."; $tipe = "error";
            } else {
                try {
                    $pesan = $db->insertUser($nama, $email) ? "Data berhasil disimpan." : "Data gagal disimpan.";
=======
            $password = $_POST["password"] ?? "";
            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid."; $tipe = "error";
            } elseif (strlen($password) < 8) {
                $pesan = "Password minimal 8 karakter."; $tipe = "error";
            } else {
                try {
                    $hash  = password_hash($password, PASSWORD_DEFAULT);
                    $pesan = $db->insertUser($nama, $email, $hash) ? "Data berhasil disimpan." : "Data gagal disimpan.";
>>>>>>> origin/main
                } catch (RuntimeException $ex) {
                    $tipe  = "error";
                    $pesan = ($ex->getCode() === 1062) ? "Email sudah terdaftar." : "Terjadi kesalahan saat menyimpan data.";
                }
            }
        }
    }
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan koneksi/penyimpanan data."; $tipe = "error"; $users = [];
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
<<<<<<< HEAD
=======
$form->addField("password", "Password (min. 8 karakter)", "password", [], ["required" => true]);
>>>>>>> origin/main
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Pengguna</title><link rel="stylesheet" href="../style.css"></head>
<body><div class="wrap">
<h2>Form Input User (OOP)</h2>
<?php if ($pesan !== ""): ?><div class="alert <?= $tipe ?>"><?= $h($pesan) ?></div><?php endif; ?>
<?php $form->displayForm(); ?>

<h3>Data Users</h3>
<table>
<<<<<<< HEAD
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td><td><?= $h($u["nama"]) ?></td><td><?= $h($u["email"]) ?></td>
        <td><form method="post" style="display:inline"><input type="hidden" name="hapus_id" value="<?= (int)$u["id"] ?>">
            <button class="link-danger" type="submit">Hapus</button></form></td>
    </tr>
    <?php endforeach; if (!$users): ?><tr><td colspan="4">Belum ada data</td></tr><?php endif; ?>
=======
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td><td><?= $h($u["nama"]) ?></td><td><?= $h($u["email"]) ?></td><td><?= $h($u["role"]) ?></td>
        <td><form method="post" style="display:inline"><input type="hidden" name="hapus_id" value="<?= (int)$u["id"] ?>">
            <button class="link-danger" type="submit">Hapus</button></form></td>
    </tr>
    <?php endforeach; if (!$users): ?><tr><td colspan="5">Belum ada data</td></tr><?php endif; ?>
>>>>>>> origin/main
</table>
</div></body></html>
