<?php
/** Fungsi bantu modul barang: validasi & upload gambar. */

const KATEGORI_BARANG = [
    "Komputer"   => "Komputer",
    "Elektronik" => "Elektronik",
    "Hand Phone" => "Hand Phone",
];
const EKSTENSI_GAMBAR = ["jpg", "jpeg", "png", "gif", "webp"];
const MAKS_UKURAN_GAMBAR = 2 * 1024 * 1024; // 2 MB

/** Validasi input form barang. Mengembalikan [$data, $errors]. */
function validasiBarang(array $post, array $files)
{
    $data = [
        "nama"       => trim($post["nama"] ?? ""),
        "kategori"   => $post["kategori"] ?? "",
        "harga_jual" => trim($post["harga_jual"] ?? ""),
        "harga_beli" => trim($post["harga_beli"] ?? ""),
        "stok"       => trim($post["stok"] ?? ""),
        "gambar"     => null,
    ];
    $errors = [];

    if ($data["nama"] === "")              $errors["nama"] = "Nama barang wajib diisi.";
    elseif (strlen($data["nama"]) > 100) $errors["nama"] = "Nama maksimal 100 karakter.";

    if (!isset(KATEGORI_BARANG[$data["kategori"]])) $errors["kategori"] = "Kategori tidak valid.";

    foreach (["harga_jual" => "Harga jual", "harga_beli" => "Harga beli", "stok" => "Stok"] as $k => $lbl) {
        $v = filter_var($data[$k], FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]);
        if ($v === false) $errors[$k] = "$lbl harus berupa angka bulat >= 0.";
        else $data[$k] = $v;
    }

    $f = $files["file_gambar"] ?? null;
    if ($f && $f["error"] !== UPLOAD_ERR_NO_FILE) {
        $ext = strtolower(pathinfo($f["name"], PATHINFO_EXTENSION));
        if ($f["error"] !== UPLOAD_ERR_OK)                    $errors["file_gambar"] = "Upload gambar gagal.";
        elseif ($f["size"] > MAKS_UKURAN_GAMBAR)              $errors["file_gambar"] = "Ukuran gambar maksimal 2 MB.";
        elseif (!in_array($ext, EKSTENSI_GAMBAR, true)
                || @getimagesize($f["tmp_name"]) === false)   $errors["file_gambar"] = "File harus gambar (jpg, png, gif, webp).";
    }
    return [$data, $errors];
}

/** Simpan gambar terunggah dengan nama acak; kembalikan path relatif atau null. */
function simpanGambar(array $f)
{
    if (($f["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
    $ext  = strtolower(pathinfo($f["name"], PATHINFO_EXTENSION));
    $nama = "brg_" . bin2hex(random_bytes(6)) . "." . $ext;
    if (move_uploaded_file($f["tmp_name"], __DIR__ . "/../../gambar/" . $nama)) {
        return "gambar/" . $nama;
    }
    return null;
}

/** Hapus file gambar lama (hanya di dalam folder gambar/). */
function hapusGambar($path)
{
    if (!$path) return;
    $file = __DIR__ . "/../../gambar/" . basename($path);
    if (is_file($file)) @unlink($file);
}

/** Bangun objek Form barang (dipakai tambah & ubah). */
function buatFormBarang($submitLabel, $cancelUrl)
{
    $form = new Form("", $submitLabel, $cancelUrl);
    $form->addField("nama", "Nama Barang", "text", [], ["required" => true, "maxlength" => 100]);
    $form->addField("kategori", "Kategori", "select", KATEGORI_BARANG);
    $form->addField("harga_jual", "Harga Jual", "number", [], ["required" => true, "min" => 0]);
    $form->addField("harga_beli", "Harga Beli", "number", [], ["required" => true, "min" => 0]);
    $form->addField("stok", "Stok", "number", [], ["required" => true, "min" => 0]);
    $form->addField("file_gambar", "File Gambar", "file", [], ["accept" => "image/*"]);
    return $form;
}
?>
