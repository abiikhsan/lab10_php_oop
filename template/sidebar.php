<?php $aktif = $routeKey ?? ""; ?>
<nav>
    <h3>Menu</h3>
    <a href="<?= e($baseUrl) ?>/barang/index" class="<?= $aktif === "barang/index" ? "active" : "" ?>">Daftar Barang</a>
<?php if (Auth::check()): ?>
    <a href="<?= e($baseUrl) ?>/dashboard/index" class="<?= $aktif === "dashboard/index" ? "active" : "" ?>">Dashboard</a>
    <a href="<?= e($baseUrl) ?>/barang/tambah" class="<?= $aktif === "barang/tambah" ? "active" : "" ?>">Tambah Barang</a>
    <a href="<?= e($baseUrl) ?>/profil/index" class="<?= $aktif === "profil/index" ? "active" : "" ?>">Profil</a>
    <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
    <a href="<?= e($baseUrl) ?>/admin/kelola" class="<?= $aktif === "admin/kelola" ? "active" : "" ?>">Kelola Pengguna</a>
    <?php endif; ?>
    <a href="<?= e($baseUrl) ?>/auth/logout">Logout</a>
<?php else: ?>
    <a href="<?= e($baseUrl) ?>/auth/login" class="<?= $aktif === "auth/login" ? "active" : "" ?>">Login</a>
    <a href="<?= e($baseUrl) ?>/auth/register" class="<?= $aktif === "auth/register" ? "active" : "" ?>">Registrasi</a>
<?php endif; ?>
</nav>
