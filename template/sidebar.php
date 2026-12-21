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
</nav>
