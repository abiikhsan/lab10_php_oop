<<<<<<< HEAD
<?php $aktif = $routeKey ?? "";
$menu = ["barang/index" => "Daftar Barang", "artikel/index" => "Daftar Artikel"];
if (Auth::check()) {
    $menu = ["dashboard/index" => "Dashboard"] + $menu + ["barang/tambah" => "Tambah Barang",
        "artikel/tambah" => "Tambah Artikel", "artikel/api-demo" => "Demo API", "profil/index" => "Profil"];
    if (Auth::user()["role"] === "admin") $menu["admin/kelola"] = "Kelola Pengguna";
    $menu["auth/logout"] = "Logout";
} else {
    $menu += ["auth/login" => "Login", "auth/register" => "Registrasi"];
} ?>
<nav>
    <h3>Menu</h3>
    <?php foreach ($menu as $url => $label): ?>
    <a href="<?= e("$baseUrl/$url") ?>" class="<?= $aktif === $url ? "active" : "" ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
=======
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
>>>>>>> origin/main
</nav>
