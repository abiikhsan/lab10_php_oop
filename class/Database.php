<?php
/**
 * Class Database - bertanggung jawab atas koneksi dan operasi data (MySQLi).
 * Semua operasi yang menerima input memakai prepared statement.
 */
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    /** Query mentah (hanya untuk SQL tetap tanpa input pengguna). */
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /** Helper prepared statement. */
    private function run($sql, $types = "", array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException("Query gagal disiapkan: " . $this->conn->error);
        }
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        if (!$stmt->execute()) {
            $code = $stmt->errno;
            $msg  = $stmt->error;
            $stmt->close();
            throw new RuntimeException($msg, $code);
        }
        return $stmt;
    }

    /* ---------- data_barang (integrasi CRUD Praktikum 8) ---------- */

    public function getAllBarang()
    {
        $r = $this->conn->query("SELECT * FROM data_barang ORDER BY id_barang DESC");
        return $r->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarang($id)
    {
        $stmt = $this->run("SELECT * FROM data_barang WHERE id_barang = ?", "i", [$id]);
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function insertBarang(array $d)
    {
        $stmt = $this->run(
            "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar)
             VALUES (?, ?, ?, ?, ?, ?)",
            "ssiiis",
            [$d["nama"], $d["kategori"], $d["harga_jual"], $d["harga_beli"], $d["stok"], $d["gambar"]]
        );
        $id = $stmt->insert_id;
        $stmt->close();
        return $id;
    }

    public function updateBarang($id, array $d)
    {
        if (!empty($d["gambar"])) {
            $stmt = $this->run(
                "UPDATE data_barang SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?, gambar=?
                 WHERE id_barang=?",
                "ssiiisi",
                [$d["nama"], $d["kategori"], $d["harga_jual"], $d["harga_beli"], $d["stok"], $d["gambar"], $id]
            );
        } else {
            $stmt = $this->run(
                "UPDATE data_barang SET nama=?, kategori=?, harga_jual=?, harga_beli=?, stok=?
                 WHERE id_barang=?",
                "ssiiii",
                [$d["nama"], $d["kategori"], $d["harga_jual"], $d["harga_beli"], $d["stok"], $id]
            );
        }
        $stmt->close();
        return true;
    }

    public function deleteBarang($id)
    {
        $stmt = $this->run("DELETE FROM data_barang WHERE id_barang = ?", "i", [$id]);
        $n = $stmt->affected_rows;
        $stmt->close();
        return $n > 0;
    }

    /* ---------- users (Latihan 3 modul) ---------- */

    public function getAllUsers()
    {
        $r = $this->conn->query("SELECT id, nama, email, role FROM users ORDER BY id");
        return $r->fetch_all(MYSQLI_ASSOC);
    }

    // Sejak Praktikum 11 kolom password_hash wajib terisi, jadi hash ikut dikirim.
    public function insertUser($nama, $email, $passwordHash)
    {
        $stmt = $this->run(
            "INSERT INTO users (nama, email, password_hash) VALUES (?, ?, ?)",
            "sss",
            [$nama, $email, $passwordHash]
        );
        $stmt->close();
        return true;
    }

    public function deleteUser($id)
    {
        $stmt = $this->run("DELETE FROM users WHERE id = ?", "i", [$id]);
        $n = $stmt->affected_rows;
        $stmt->close();
        return $n > 0;
    }

    /* ---------- autentikasi (Praktikum 11) ---------- */

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user"; // role selalu 'user'; admin hanya lewat phpMyAdmin
        $stmt = $this->run(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)",
            "ssss",
            [$nama, $email, $passwordHash, $role]
        );
        $stmt->close();
        return true;
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
