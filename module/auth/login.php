<?php
$pesan = "";

if (Auth::check()) {
    redirect($baseUrl . "/dashboard/index");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true); // cegah session fixation
            // hanya data non-sensitif yang masuk session (tanpa password / hash)
            $_SESSION["user"] = [
                "id"    => (int) $user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];
            setFlash("success", "Login berhasil. Selamat datang, " . $user["nama"] . ".");
            redirect($baseUrl . "/dashboard/index");
        } else {
            // pesan sengaja umum: tidak membocorkan apakah email terdaftar
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<h2>Login</h2>
<?php if ($pesan !== ""): ?>
<div class="alert error"><?= e($pesan) ?></div>
<?php endif; ?>
<form method="post" class="auth-form">
    <div class="input">
        <label>Email</label>
        <input type="email" name="email" value="<?= e($_POST["email"] ?? "") ?>" required>
    </div>
    <div class="input">
        <label>Password</label>
        <input type="password" name="password" required>
    </div>
    <div class="submit"><button type="submit">Login</button></div>
</form>
<p><a href="<?= e($baseUrl) ?>/auth/register">Belum punya akun? Registrasi</a></p>
