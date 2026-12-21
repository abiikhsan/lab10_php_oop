<?php
$pesan = "";
$tipe  = "error";
$nama  = "";
$email = "";

if (Auth::check()) {
    redirect($baseUrl . "/dashboard/index");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $password   = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                // role tidak diambil dari form; registerUser() selalu mengisi 'user'
                if ($db->registerUser($nama, $email, $hash)) {
                    $pesan = "Registrasi berhasil. Silakan login.";
                    $tipe  = "success";
                    $nama = $email = "";
                } else {
                    $pesan = "Registrasi gagal.";
                }
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            // 1062 = duplicate entry (dua orang mendaftar dengan email sama bersamaan)
            $pesan = ($e->getCode() === 1062)
                ? "Email sudah terdaftar."
                : "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ""): ?>
<div class="alert <?= e($tipe) ?>"><?= e($pesan) ?></div>
<?php endif; ?>
<form method="post" class="auth-form">
    <div class="input">
        <label>Nama</label>
        <input type="text" name="nama" value="<?= e($nama) ?>" required>
    </div>
    <div class="input">
        <label>Email</label>
        <input type="email" name="email" value="<?= e($email) ?>" required>
    </div>
    <div class="input">
        <label>Password</label>
        <input type="password" name="password" minlength="8" required>
    </div>
    <div class="input">
        <label>Konfirmasi Password</label>
        <input type="password" name="konfirmasi" minlength="8" required>
    </div>
    <div class="submit"><button type="submit">Daftar</button></div>
</form>
<p><a href="<?= e($baseUrl) ?>/auth/login">Sudah punya akun? Login</a></p>
