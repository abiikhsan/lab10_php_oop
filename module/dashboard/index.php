<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= e($user["nama"]) ?>.</p>
<table class="info">
    <tr><th>Email</th><td><?= e($user["email"]) ?></td></tr>
    <tr><th>Role</th><td><?= e($user["role"]) ?></td></tr>
    <tr><th>Jumlah data barang</th><td><?= count($db->getAllBarang()) ?></td></tr>
</table>
<p>
    <a class="btn" href="<?= e($baseUrl) ?>/barang/index">Kelola Barang</a>
    <a href="<?= e($baseUrl) ?>/auth/logout">Logout</a>
</p>
