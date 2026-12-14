<?php
/**
 * Front controller + router (whitelist).
 * Semua request masuk lewat file ini (lihat .htaccess).
 */
// cookie session tidak bisa dibaca JavaScript dan tidak ikut dikirim dari situs lain
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start(); // harus paling awal, sebelum ada output apa pun
ob_start();      // supaya header()/redirect tetap bisa dipakai setelah template dimuat

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$baseUrl = rtrim($config["base_url"], "/");

/* ---------- helper global untuk template & modul ---------- */
function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}
function setFlash($type, $msg)
{
    $_SESSION["flash"] = ["type" => $type, "msg" => $msg];
}
function redirect($url)
{
    header("Location: " . $url);
    exit;
}

/* ---------- ambil path: PATH_INFO, fallback ke REQUEST_URI ---------- */
$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "") {
    $uri  = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
    $path = substr($uri, strlen($baseUrl));
    $path = preg_replace('#^/index\.php#', "", (string)$path);
}
$segments = array_values(array_filter(explode("/", trim($path, "/")), "strlen"));
$module   = $segments[0] ?? "barang";
$page     = $segments[1] ?? "index";

/* ---------- whitelist route ---------- */
$routes = [
    "barang/index"  => __DIR__ . "/module/barang/index.php",
    "barang/tambah" => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"   => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"  => __DIR__ . "/module/barang/hapus.php",
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login"    => __DIR__ . "/module/auth/login.php",
    "auth/logout"   => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"  => __DIR__ . "/module/profil/index.php",
    "admin/kelola"  => __DIR__ . "/module/admin/kelola.php",
];
$routeKey = $module . "/" . $page;

/* ---------- route yang wajib login ---------- */
$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "barang/tambah",
    "barang/ubah",
    "barang/hapus",
];
/* ---------- route khusus role tertentu ---------- */
$adminRoutes = [
    "admin/kelola",
];

// Diperiksa di server SEBELUM template dimuat, supaya redirect/403 tidak tercampur HTML
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
if (in_array($routeKey, $adminRoutes, true)) {
    Auth::requireRole("admin");
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    try {
        $db = new Database();
        require $routes[$routeKey];
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        http_response_code(500);
        echo "<h2>500 - Terjadi kesalahan pada server</h2>";
        echo "<p>" . e($ex instanceof RuntimeException ? $ex->getMessage() : "Silakan coba lagi.") . "</p>";
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo '<p><a href="' . e($baseUrl) . '/barang/index">Kembali ke Daftar Barang</a></p>';
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
?>
