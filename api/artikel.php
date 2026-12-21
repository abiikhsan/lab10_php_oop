<?php
// REST API artikel: GET publik; POST, PUT, PATCH, DELETE wajib login + token CSRF
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();
require_once __DIR__ . "/../class/Database.php";
require_once __DIR__ . "/../class/Auth.php";
header("Content-Type: application/json; charset=utf-8");

function kirim($status, array $body)
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}
function gagal($status, $message)
{
    kirim($status, ["success" => false, "message" => $message]);
}

$method = $_SERVER["REQUEST_METHOD"];
if (!in_array($method, ["GET", "POST", "PUT", "PATCH", "DELETE"], true)) {
    header("Allow: GET, POST, PUT, PATCH, DELETE");
    gagal(405, "Method tidak diizinkan");
}
if ($method !== "GET") {
    if (!Auth::check()) gagal(401, "Silakan login terlebih dahulu");
    if (!hash_equals($_SESSION["csrf_token"] ?? "-", $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "")) {
        gagal(403, "Token CSRF tidak valid");
    }
}

$id = null;
if (isset($_GET["id"])) {
    $id = filter_var($_GET["id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($id === false) gagal(400, "ID tidak valid");
}
if (in_array($method, ["PUT", "PATCH", "DELETE"], true) && !$id) gagal(400, "ID tidak valid");

try {
    $db = new Database();
    $lama = $id ? $db->getArticleById($id) : null;
    if ($id && !$lama) gagal(404, "Artikel tidak ditemukan");

    if ($method === "GET") {
        kirim(200, ["success" => true, "data" => $id ? $lama : $db->getAllArticles()]);
    }
    if ($method === "DELETE") {
        $db->deleteArticle($id);
        kirim(200, ["success" => true, "message" => "Artikel berhasil dihapus"]);
    }

    $input = json_decode(file_get_contents("php://input"), true);
    if (!is_array($input)) gagal(400, "Body harus berupa JSON yang valid");
    if ($method === "PATCH") $input += $lama; // field yang tidak dikirim memakai nilai lama

    $judul = is_string($input["judul"] ?? null) ? trim($input["judul"]) : "";
    $isi = is_string($input["isi"] ?? null) ? trim($input["isi"]) : "";
    if ($judul === "" || $isi === "") gagal(400, "Judul dan isi wajib diisi");
    if (strlen($judul) > 150) gagal(400, "Judul maksimal 150 karakter");

    if ($method === "POST") {
        $baru = $db->insertArticle($judul, $isi);
        kirim(201, ["success" => true, "message" => "Artikel berhasil ditambahkan", "id" => $baru]);
    }
    $db->updateArticle($id, $judul, $isi);
    kirim(200, ["success" => true, "message" => "Artikel berhasil diperbarui"]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    gagal(500, "Terjadi kesalahan pada server");
}
