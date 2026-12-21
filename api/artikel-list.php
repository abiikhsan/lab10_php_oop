<?php
require_once __DIR__ . "/../class/Database.php";
header("Content-Type: application/json; charset=utf-8");
try {
    $q = is_string($_GET["q"] ?? "") ? trim($_GET["q"] ?? "") : "";
    $page = filter_input(INPUT_GET, "page", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 100000]]) ?: 1;
    [$items, $total] = (new Database())->searchArticles($q, $page);
    echo json_encode(["success" => true, "data" => $items, "pagination" => [
        "current_page" => $page, "per_page" => 10, "total" => $total, "total_pages" => (int) ceil($total / 10),
    ]], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Terjadi kesalahan saat mengambil data."]);
}
