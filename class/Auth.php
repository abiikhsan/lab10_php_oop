<?php
/**
 * Class Auth - pemeriksaan status login dan role.
 * Mengasumsikan session sudah dimulai oleh index.php (session_start()).
 */
class Auth
{
    // URL dasar diambil dari config.php supaya tidak ditulis keras di banyak tempat
    private static function baseUrl()
    {
        require __DIR__ . "/../config.php";
        return rtrim($config["base_url"], "/");
    }

    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            $_SESSION["flash"] = ["type" => "error", "msg" => "Silakan login terlebih dahulu."];
            header("Location: " . self::baseUrl() . "/auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>
