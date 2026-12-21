<?php
// Pemeriksaan kedua (router sudah memeriksa): modul ini tidak boleh jalan tanpa role admin.
Auth::requireRole("admin");
$users = $db->getAllUsers();
?>
<h2>Kelola Pengguna</h2>
<p>Halaman ini hanya untuk role <strong>admin</strong>.</p>
<table>
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int) $u["id"] ?></td>
        <td><?= e($u["nama"]) ?></td>
        <td><?= e($u["email"]) ?></td>
        <td><?= e($u["role"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
