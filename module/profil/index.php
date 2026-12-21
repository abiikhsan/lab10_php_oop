<?php $user = Auth::user(); ?>
<h2>Profil Saya</h2>
<table class="info">
    <tr><th>ID</th><td><?= (int) $user["id"] ?></td></tr>
    <tr><th>Nama</th><td><?= e($user["nama"]) ?></td></tr>
    <tr><th>Email</th><td><?= e($user["email"]) ?></td></tr>
    <tr><th>Role</th><td><?= e($user["role"]) ?></td></tr>
</table>
<p><small>Data diambil dari session, bukan dari query ulang ke database.</small></p>
