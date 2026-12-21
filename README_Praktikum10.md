# Praktikum 10: PHP OOP dan Framework Modular

Repositori **Lab10Web** untuk tugas Praktikum Pemrograman Web 10 — class, object, class library
(`Form` dan `Database`), routing, dan struktur aplikasi modular. Aplikasi yang dibangun adalah
**hasil integrasi CRUD Data Barang dari Praktikum 8** ke dalam kerangka aplikasi modular.

## Identitas Mahasiswa
* **Nama:** Abi Ikhsan Maulana
* **NIM:** 312510270
* **Program Studi:** Teknik Informatika
* **Kampus:** Universitas Pelita Bangsa

---

## 1. Deskripsi Project

Pada **Praktikum 8**, CRUD `data_barang` dibuat secara prosedural: setiap halaman (`index.php`,
`tambah.php`, `ubah.php`, `hapus.php`) memanggil `koneksi.php` dan menulis query/HTML sendiri.
Pada **Praktikum 10**, CRUD yang sama dipindahkan ke struktur OOP + modular:

| Aspek | Praktikum 8 (prosedural) | Praktikum 10 (OOP + modular) |
|---|---|---|
| Koneksi database | `koneksi.php` (`mysqli_connect`) | `config.php` + `class/Database.php` |
| Query | String SQL digabung dengan input (`'{$nama}'`) | **Prepared statement** di class `Database` |
| Form | HTML ditulis manual di `tambah.php` & `ubah.php` | `class/Form.php` (satu class dipakai tambah & ubah) |
| Halaman | File terpisah di root, URL `tambah.php` | `module/barang/` + **router** `index.php`, URL `/barang/tambah` |
| Layout | HTML header/footer diulang di tiap file | `template/header.php`, `sidebar.php`, `footer.php` |
| URL | `ubah.php?id=3` | `.htaccess` + whitelist route: `/barang/ubah?id=3` |
| Hapus | Link GET `hapus.php?id=3` | Form **POST** + konfirmasi |
| Upload gambar | Nama asli file, tanpa validasi | Validasi ekstensi/ukuran/isi gambar, nama acak |

Database tetap **`latihan1`** dengan tabel **`data_barang`** yang sama seperti Praktikum 8, sehingga data lama dapat dipakai.

## 2. Kebutuhan Perangkat
* PHP 8.0+ dengan ekstensi `mysqli` (XAMPP / Laragon)
* Apache dengan **mod_rewrite** aktif dan `AllowOverride All`
* MySQL / MariaDB
* Browser dan Visual Studio Code

## 3. Instalasi
1. Salin folder `lab10_php_oop/` ke docroot web server (`C:\xampp\htdocs\` atau `C:\laragon\www\`).
2. Jalankan **Apache** dan **MySQL** dari XAMPP/Laragon.
3. Buat database dan tabel: buka phpMyAdmin → tab **Import** → pilih `lab10_php_oop/sql/database.sql`
   (atau jalankan `mysql -u root < lab10_php_oop/sql/database.sql`).
4. Sesuaikan `lab10_php_oop/config.php` bila perlu (lihat bagian 4).
5. Pastikan `mod_rewrite` aktif dan folder project diizinkan memakai `.htaccess`
   (XAMPP: `httpd.conf` → `AllowOverride All`; modul `rewrite_module` tidak diberi `#`).
6. Buka **http://localhost/lab10_php_oop/**

## 4. Konfigurasi Database
File `lab10_php_oop/config.php`:

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan1",
    "base_url" => "/lab10_php_oop"   // harus sama dengan nama folder & RewriteBase di .htaccess
];
```
Jika nama folder project diubah, ubah juga `base_url` dan `RewriteBase` pada `.htaccess`.
Jangan mengunggah kredensial database produksi ke repository publik.

## 5. Struktur Folder
```
lab10_php_oop/
├── .htaccess            # URL rewrite Apache
├── config.php           # konfigurasi database & base_url
├── index.php            # front controller + router (whitelist)
├── style.css
├── class/
│   ├── Database.php     # koneksi & operasi data (prepared statement)
│   └── Form.php         # pembangun form dinamis
├── module/
│   └── barang/          # index, tambah, ubah, hapus (+ helper.php)
├── template/            # header, sidebar, footer
├── gambar/              # folder upload gambar barang
├── latihan/             # Latihan 1-3 & pengayaan (mobil, mahasiswa, produk, form, database)
└── sql/database.sql     # skema + data awal
```
Folder `class/`, `module/`, `template/` memiliki `.htaccess` `Require all denied` sehingga tidak bisa dibuka langsung dari browser.

## 6. Daftar Route
| URL | File | Keterangan |
|---|---|---|
| `/lab10_php_oop/` | → `barang/index` | Route default |
| `/lab10_php_oop/barang/index` | `module/barang/index.php` | Daftar barang |
| `/lab10_php_oop/barang/tambah` | `module/barang/tambah.php` | Form tambah barang |
| `/lab10_php_oop/barang/ubah?id=N` | `module/barang/ubah.php` | Form ubah barang |
| `/lab10_php_oop/barang/hapus` | `module/barang/hapus.php` | Hapus (hanya POST) |
| selain di atas | — | **404** |

Halaman latihan (diakses langsung): `latihan/mobil.php`, `latihan/mahasiswa.php`, `latihan/produk.php`,
`latihan/form_input.php`, `latihan/tes_koneksi.php`, `latihan/user_input.php`.

## 7. Langkah Pengujian
1. Buka `/lab10_php_oop/barang/index` → daftar barang tampil.
2. **Tambah**: `/barang/tambah` → isi form + pilih gambar → *Simpan* → muncul pesan sukses.
3. **Validasi**: kosongkan nama / isi harga negatif / unggah file bukan gambar → pesan error muncul, input tidak hilang.
4. **Ubah**: klik *Ubah* → form terisi data lama → ubah → *Simpan Perubahan*.
5. **Hapus**: klik *Hapus* → konfirmasi → data dan file gambarnya terhapus.
6. **Karakter khusus**: tambah barang bernama `Mouse "Gaming" O'Neil & Co <b>RGB</b>` → tersimpan dan tampil sebagai teks biasa.
7. **404**: buka `/lab10_php_oop/admin/rahasia` dan `/barang/ubah?id=9999` → halaman 404.
8. **Proteksi**: buka `/lab10_php_oop/class/Database.php` → 403 Forbidden.

---

## 8. Dokumentasi Screenshot
Screenshot diambil dari aplikasi yang dijalankan pada Apache + PHP 8.3 + MariaDB (URL terlihat pada bilah alamat).

### 8.1 Struktur Direktori
![Struktur direktori](screenshots/01_struktur_direktori.png)

### 8.2 Class dan Object (Mobil, Mahasiswa, Produk)
**Kode class Mobil**

![Kode class Mobil](screenshots/02_kode_class_mobil.png)

**Output class Mobil** (dua object independen; warna `$mobilA` diubah, `$mobilB` tetap)

![Output class Mobil](screenshots/03_output_class_mobil.png)

**Latihan 1 — class Mahasiswa** (tiga object, bukti independen)

![Latihan 1](screenshots/04_latihan1_mahasiswa.png)

**Pengayaan A — class Produk**

![Class Produk](screenshots/04b_pengayaan_produk.png)

### 8.3 Class Form
**Kode `Form.php` (bagian 1: properti, constructor, addField, setValues/setErrors)**

![Kode Form 1](screenshots/05_kode_class_form.png)

**Kode `Form.php` (bagian 2: displayForm)**

![Kode Form 2](screenshots/05b_kode_class_form_displayform.png)

**Penggunaan Form** — field text, password, date, radio, select (default Islam), checkbox, textarea (default)

![Penggunaan Form](screenshots/06_penggunaan_form.png)

**Hasil POST** — data ditampilkan ulang dengan escaping HTML; checkbox mengirim beberapa nilai

![Hasil POST form](screenshots/07_form_hasil_post.png)

### 8.4 Class Database dan Koneksi
**Kode `Database.php`**

![Kode Database](screenshots/08_kode_class_database.png)

**`config.php`**

![Kode config](screenshots/09b_kode_config.png)

**Uji koneksi**

![Koneksi database](screenshots/09_koneksi_database.png)

**Integrasi Form + Database (tabel users).** Nama `Robert'); DROP TABLE users;--` tersimpan sebagai data biasa (prepared statement) dan tabel tetap utuh.

![Insert user](screenshots/10_user_insert_aman_sqli.png)

**Email duplikat ditolak dengan pesan yang ramah**

![Email duplikat](screenshots/10b_user_email_duplikat.png)

### 8.5 Template, Router, dan .htaccess
**`template/header.php`**

![Template header](screenshots/11_kode_template_header.png)

**`template/sidebar.php`**

![Template sidebar](screenshots/11b_kode_template_sidebar_footer.png)

**`index.php` (front controller + whitelist route)**

![Kode router](screenshots/12_kode_router_index.png)

**`.htaccess`**

![Kode htaccess](screenshots/13_kode_htaccess.png)

### 8.6 Routing
`/lab10_php_oop/barang/index`

![Route index](screenshots/14_route_barang_index.png)

`/lab10_php_oop/` (route default → barang/index)

![Route default](screenshots/14b_route_default_root.png)

`/lab10_php_oop/barang/tambah`

![Route tambah](screenshots/15_route_barang_tambah.png)

### 8.7 Pengujian CRUD
**Create — validasi server-side gagal** (error per field, input tidak hilang)

![Validasi](screenshots/16_tambah_validasi_error.png)

**Create — berhasil** (nama dengan tanda kutip & tag HTML, gambar terunggah)

![Tambah berhasil](screenshots/17_tambah_berhasil.png)

**Update — form terisi data lama**

![Ubah form](screenshots/18_ubah_form_terisi.png)

**Update — berhasil**

![Ubah berhasil](screenshots/19_ubah_berhasil.png)

**Delete — berhasil**

![Hapus berhasil](screenshots/20_hapus_berhasil.png)

**Isi tabel di database setelah pengujian**

![Isi database](screenshots/24_hasil_database.png)

### 8.8 Halaman 404 dan Proteksi
Route tidak terdaftar (`/admin/rahasia`)

![404 route](screenshots/21_404_route_tidak_terdaftar.png)

Data tidak ditemukan (`/barang/ubah?id=9999`)

![404 data](screenshots/22_404_data_tidak_ditemukan.png)

Percobaan path traversal (`/barang/../../etc/passwd`) ditolak server

![Path traversal](screenshots/22b_404_path_traversal.png)

Akses langsung ke `class/Database.php` ditolak (403)

![403 class](screenshots/23_akses_langsung_class_ditolak.png)

---

## 9. Kendala dan Solusi
| Kendala | Penyebab | Solusi |
|---|---|---|
| Halaman tambah barang menampilkan **500** saat data valid | Validasi memakai `mb_strlen()`, padahal ekstensi `mbstring` tidak aktif pada PHP yang dipakai | Diganti `strlen()` sehingga tidak bergantung pada ekstensi tambahan |
| Query Praktikum 8 rawan **SQL injection** (`'{$nama}'`) | Input digabung langsung ke string SQL | Semua query di class `Database` memakai `prepare()` + `bind_param()`; diuji dengan input `Robert'); DROP TABLE users;--` |
| Teks bertanda kutip / `<b>` merusak tampilan (XSS) | Output dicetak tanpa escape | Semua output dilewatkan `htmlspecialchars` (fungsi `e()` dan `Form::e()`) |
| Hapus lewat link GET bisa terpicu tanpa sengaja | `hapus.php?id=` mudah dipanggil crawler/prefetch | Hapus diubah menjadi form **POST** + konfirmasi JavaScript |
| Upload gambar menimpa file / menerima file apa saja | Nama asli dipakai & tidak ada validasi | Validasi ekstensi, ukuran (maks 2 MB), `getimagesize()`, nama acak, dan `.htaccess` yang melarang eksekusi PHP di `gambar/` |
| `header('Location')` gagal setelah template dimuat | Template sudah mengirim output sebelum modul berjalan | `ob_start()` pada router agar redirect tetap bisa dikirim |
| URL `/barang/tambah` menghasilkan 404 bawaan Apache | `mod_rewrite` / `AllowOverride` belum aktif, atau `RewriteBase` tidak sama dengan nama folder | Aktifkan `rewrite_module`, set `AllowOverride All`, samakan `RewriteBase` dan `base_url` |
| File `class/*.php` bisa dibuka langsung dari browser | `.htaccess` hanya menulis ulang file yang tidak ada | Tambah `.htaccess` `Require all denied` di `class/`, `module/`, `template/` |

## 10. Jawaban Pertanyaan Pemahaman
Lihat **[LAPORAN.md](LAPORAN.md)**.
