<?php
/**
 * Front controller + router (whitelist).
 * Semua request masuk lewat file ini (lihat .htaccess).
 */
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

require_once __DIR__ . "/class/Auth.php";
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();
$_SESSION["csrf_token"] ??= bin2hex(random_bytes(32));
ob_start(); // supaya header()/redirect tetap bisa dipakai setelah template dimuat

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
$routes = [];
foreach (["barang/index", "barang/tambah", "barang/ubah", "barang/hapus", "artikel/index", "artikel/tambah", "artikel/ubah", "artikel/api-demo", "auth/register", "auth/login", "auth/logout", "dashboard/index", "profil/index", "admin/kelola"] as $r) {
    $routes[$r] = __DIR__ . "/module/$r.php";
}
$routeKey = $module . "/" . $page;

$protected = ["barang/tambah", "barang/ubah", "barang/hapus", "artikel/tambah", "artikel/ubah", "dashboard/index", "profil/index"];
if (in_array($routeKey, $protected, true)) Auth::requireLogin();
if ($routeKey === "admin/kelola") Auth::requireRole("admin");
if (str_starts_with($routeKey, "artikel/") && $_SERVER["REQUEST_METHOD"] === "POST"
    && !hash_equals($_SESSION["csrf_token"], (string) ($_POST["csrf"] ?? ""))) {
    http_response_code(403);
    exit("403 - Token CSRF tidak valid.");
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
        echo "<p>" . "Silakan coba lagi." . "</p>";
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo '<p><a href="' . e($baseUrl) . '/barang/index">Kembali ke Daftar Barang</a></p>';
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
?>
