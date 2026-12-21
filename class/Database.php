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
<<<<<<< HEAD
        return $this->run("SELECT * FROM users ORDER BY id")->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function findUserByEmail($email)
    {
        return $this->run("SELECT * FROM users WHERE email = ? LIMIT 1", "s", [$email])->get_result()->fetch_assoc() ?: null;
    }
    public function registerUser($nama, $email, $hash)
    {
        return (bool) $this->run("INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, 'user')", "sss", [$nama, $email, $hash]);
    }
    public function insertUser($nama, $email, $hash = null)
    {
        return $this->registerUser($nama, $email, $hash ?? password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT));
    }

    /* ---------- artikel ---------- */
    public function getAllArticles()
    {
        return $this->run("SELECT id, judul, isi FROM artikel ORDER BY id DESC")->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function getArticleById($id)
    {
        return $this->run("SELECT id, judul, isi FROM artikel WHERE id = ?", "i", [$id])->get_result()->fetch_assoc();
    }
    public function insertArticle($judul, $isi)
    {
        return $this->run("INSERT INTO artikel (judul, isi) VALUES (?, ?)", "ss", [$judul, $isi])->insert_id;
    }
    public function updateArticle($id, $judul, $isi)
    {
        return (bool) $this->run("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?", "ssi", [$judul, $isi, $id]);
    }
    public function deleteArticle($id)
    {
        return $this->run("DELETE FROM artikel WHERE id = ?", "i", [$id])->affected_rows > 0;
    }
    public function searchArticles($q, $page, $perPage = 10)
    {
        $like = "%" . addcslashes($q, "%_\\") . "%";
        $total = (int) $this->run("SELECT COUNT(*) FROM artikel WHERE judul LIKE ?", "s", [$like])->get_result()->fetch_row()[0];
        $items = $this->run("SELECT id, judul, isi FROM artikel WHERE judul LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?",
            "sii", [$like, $perPage, ($page - 1) * $perPage])->get_result()->fetch_all(MYSQLI_ASSOC);
        return [$items, $total];
=======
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
>>>>>>> origin/main
    }

    public function deleteUser($id)
    {
        $stmt = $this->run("DELETE FROM users WHERE id = ?", "i", [$id]);
        $n = $stmt->affected_rows;
        $stmt->close();
        return $n > 0;
    }

<<<<<<< HEAD
=======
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

>>>>>>> origin/main
    public function close()
    {
        $this->conn->close();
    }
}
?>
