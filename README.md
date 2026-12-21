<<<<<<< HEAD
# Lab10Web: Praktikum 10-13

Abi Ikhsan Maulana (312510270), Teknik Informatika, Universitas Pelita Bangsa

## Cara menjalankan
1. Salin folder `lab10_php_oop` ke `htdocs`, aktifkan Apache (mod_rewrite) dan MySQL.
2. Impor `database.sql` (data contoh barang: bagian INSERT di `sql/database.sql`). Database lama: `sql/migrasi_praktikum11.sql` (baca komentarnya, ada perintah DELETE).
3. Sesuaikan `config.php`, lalu buka `http://localhost/lab10_php_oop/`.
4. Daftar akun lewat `/auth/register`. Admin: `UPDATE users SET role='admin' WHERE email='...';`

## Isi per modul
| Praktikum | Materi | File |
|---|---|---|
| 10 | OOP, Form, Database, routing | `class/`, `module/barang/`, `template/`, `latihan/` |
| 11 | Registrasi, login, session, role | `class/Auth.php`, `module/auth/`, `dashboard/`, `profil/`, `admin/` |
| 12 | REST API, Fetch | `api/artikel.php`, `assets/js/artikel-api.js` |
| 13 | Pagination, pencarian, pengujian | `api/artikel-list.php`, `assets/js/artikel-list.js`, `LAPORAN_PRAKTIKUM13.md` |

## Route
`barang/{index,tambah,ubah,hapus}`, `artikel/{index,tambah,ubah,api-demo}`, `auth/{register,login,logout}`, `dashboard/index`, `profil/index`, `admin/kelola`

## API
| Method | URL | Akses |
|---|---|---|
| GET | `api/artikel.php` (`?id=`) | publik |
| POST, PUT, PATCH, DELETE | `api/artikel.php` (`?id=`) | login + header `X-CSRF-Token` |
| GET | `api/artikel-list.php?q=&page=` | publik |

Body JSON: `{"judul":"...","isi":"..."}`. Respons: `{"success":true,"data":...}` atau `{"success":false,"message":"..."}`.

Pagination memakai `LIMIT 10 OFFSET (page-1)*10`, data diambil dengan Fetch, pencarian diberi jeda 350 ms (debounce).

Screenshot: `screenshots/pt10` s.d. `pt13`.
=======
# Praktikum 10 dan 11: PHP OOP, Framework Modular, serta Autentikasi dan Manajemen Sesi

Repositori **Lab10Web** untuk tugas Praktikum Pemrograman Web 10 — class, object, class library
(`Form` dan `Database`), routing, dan struktur aplikasi modular. Aplikasi yang dibangun adalah
**hasil integrasi CRUD Data Barang dari Praktikum 8** ke dalam kerangka aplikasi modular.

**Praktikum 11** melanjutkan project yang sama (tidak membuat aplikasi baru): ditambahkan registrasi,
login, logout, session, dan pembatasan akses berdasarkan status login/role. Ringkasan perubahannya ada
di **bagian 11**, dan pengujian + screenshot-nya di **bagian 12**.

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
   Jika database `latihan1` sudah ada dari Praktikum 10 (tabel `users` lama tanpa kolom password),
   import `lab10_php_oop/sql/migrasi_praktikum11.sql` saja.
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
│   ├── Auth.php         # [P11] cek login & role (check, user, requireLogin, requireRole)
│   ├── Database.php     # koneksi & operasi data (prepared statement) + findUserByEmail, registerUser
│   └── Form.php         # pembangun form dinamis
├── module/
│   ├── admin/           # [P11] kelola.php (khusus role admin)
│   ├── auth/            # [P11] register.php, login.php, logout.php
│   ├── barang/          # index, tambah, ubah, hapus (+ helper.php)
│   ├── dashboard/       # [P11] index.php
│   └── profil/          # [P11] index.php
├── template/            # header, sidebar (menu sesuai status login), footer
├── gambar/              # folder upload gambar barang
├── latihan/             # Latihan 1-3 & pengayaan (mobil, mahasiswa, produk, form, database)
├── sql/database.sql     # skema + data awal (users sudah berisi password_hash & role)
└── sql/migrasi_praktikum11.sql  # [P11] ALTER tabel users untuk database lama
```
Folder `class/`, `module/`, `template/` memiliki `.htaccess` `Require all denied` sehingga tidak bisa dibuka langsung dari browser.

## 6. Daftar Route
| URL | File | Keterangan |
|---|---|---|
| `/lab10_php_oop/` | → `barang/index` | Route default |
| `/lab10_php_oop/barang/index` | `module/barang/index.php` | Daftar barang (publik) |
| `/lab10_php_oop/barang/tambah` | `module/barang/tambah.php` | Form tambah barang — **wajib login** |
| `/lab10_php_oop/barang/ubah?id=N` | `module/barang/ubah.php` | Form ubah barang — **wajib login** |
| `/lab10_php_oop/barang/hapus` | `module/barang/hapus.php` | Hapus (hanya POST) — **wajib login** |
| `/lab10_php_oop/auth/register` | `module/auth/register.php` | Registrasi (publik) |
| `/lab10_php_oop/auth/login` | `module/auth/login.php` | Login (publik) |
| `/lab10_php_oop/auth/logout` | `module/auth/logout.php` | Logout |
| `/lab10_php_oop/dashboard/index` | `module/dashboard/index.php` | Dashboard — **wajib login** |
| `/lab10_php_oop/profil/index` | `module/profil/index.php` | Profil dari session — **wajib login** |
| `/lab10_php_oop/admin/kelola` | `module/admin/kelola.php` | Daftar pengguna — **role admin** (selain itu 403) |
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

## 9. Kendala dan Solusi (Praktikum 10)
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
Lihat **[LAPORAN.md](LAPORAN.md)** (Praktikum 10 pada bagian B, Praktikum 11 pada bagian F).

---

## 11. Praktikum 11 — Autentikasi dan Manajemen Sesi

### 11.1 Yang ditambahkan / diubah
| File | Perubahan |
|---|---|
| `class/Auth.php` | **Baru.** `check()`, `user()`, `requireLogin()`, `requireRole($role)`. URL redirect diambil dari `base_url` di `config.php`. |
| `class/Database.php` | Ditambah `findUserByEmail()` dan `registerUser()` (prepared statement). Method CRUD lama tetap. `getAllUsers()` kini ikut mengambil `role`, `insertUser()` menerima hash password. |
| `index.php` | `session_start()` dipindah ke baris paling awal, memuat `Auth.php`, route baru masuk whitelist, ada `$protectedRoutes` dan `$adminRoutes` yang diperiksa **sebelum** template dimuat. |
| `module/auth/` | **Baru.** `register.php`, `login.php`, `logout.php`. |
| `module/dashboard/index.php` | **Baru.** Dashboard terproteksi. |
| `module/profil/index.php` | **Baru.** Profil dari data session (tugas no. 4). |
| `module/admin/kelola.php` | **Baru.** Daftar pengguna, hanya role `admin` (tugas no. 5). |
| `template/sidebar.php` | Menu berubah sesuai status login; menu admin hanya muncul untuk admin. |
| `template/header.php` | Judul diperbarui dan menampilkan nama + role pengguna yang sedang login. |
| `latihan/user_input.php` | Ditambah field password karena kolom `password_hash` sekarang `NOT NULL`. |
| `sql/` | `database.sql` diperbarui; `migrasi_praktikum11.sql` untuk database lama. |

Nama route memakai `barang/...` (bukan `artikel/...` seperti contoh di modul) karena modul CRUD
di project ini adalah data barang. Nama folder tetap `lab10_php_oop`, jadi semua `/Lab10Web/` pada
contoh modul diganti dengan `base_url` dari `config.php`.

### 11.2 Skema tabel `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, PK, AUTO_INCREMENT | |
| `nama` | VARCHAR(100) NOT NULL | |
| `email` | VARCHAR(120) NOT NULL, **UNIQUE** | |
| `password_hash` | VARCHAR(255) NOT NULL | hasil `password_hash()`, bukan password asli |
| `role` | VARCHAR(20) NOT NULL DEFAULT `'user'` | `user` atau `admin` |

Perubahan dari Praktikum 10:
```sql
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
-- baris lama (data uji P10, tanpa password) dihapus, lalu:
ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;
```
Langkah lengkapnya ada di `sql/migrasi_praktikum11.sql`.

### 11.3 Akun uji
Tidak ada akun bawaan. Semua akun dibuat lewat `/auth/register` (role otomatis `user`).
Untuk menguji role admin, daftar satu akun lalu naikkan role-nya lewat phpMyAdmin / SQL:
```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
```
Password akun uji dipilih sendiri saat registrasi dan tidak disimpan di repository.

### 11.4 Cara menjalankan
1. Jalankan Apache + MySQL, import `sql/database.sql` (atau `sql/migrasi_praktikum11.sql` bila `latihan1` sudah ada).
2. Pastikan `base_url` di `config.php` dan `RewriteBase` di `.htaccess` sama dengan nama folder (`/lab10_php_oop`).
3. Buka `http://localhost/lab10_php_oop/auth/register`, buat akun, lalu login.

### 11.5 Catatan keamanan yang diterapkan
* Password disimpan dengan `password_hash()` dan diperiksa dengan `password_verify()`.
* `session_regenerate_id(true)` setelah login berhasil; cookie session `HttpOnly` dan `SameSite=Lax`.
* Session hanya berisi `id`, `nama`, `email`, `role` (tanpa password / hash).
* Pesan gagal login sama untuk email tidak ada maupun password salah.
* Role selalu `user` saat registrasi publik; field `role` di POST diabaikan.
* Semua route terlindungi dicek di server (router), bukan hanya disembunyikan dari menu.
* Logout memakai link GET seperti di modul; untuk aplikasi nyata sebaiknya POST + token CSRF.

---

## 12. Pengujian Praktikum 11 dan Screenshot
Pengujian mengikuti 12 skenario pada modul. Hasil tiap skenario:

| No | Skenario | Hasil | Bukti |
|---|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil | 33 |
| 2 | Data kosong / email tidak valid | Ditolak server: "Nama dan email yang valid wajib diisi." | 34 |
| 3 | Password < 8 karakter | Ditolak: "Password minimal 8 karakter." (juga konfirmasi beda: 35b) | 35, 35b |
| 4 | Email sudah dipakai | "Email sudah terdaftar." | 36b |
| 5 | Registrasi valid | Tersimpan, kolom `password_hash` berisi hash `$2y$...` | 36, 37 |
| 6 | Login password salah | "Email atau password tidak sesuai." | 38 |
| 7 | Login benar | Session dibuat, dashboard terbuka | 39 |
| 8 | Dashboard / tambah barang tanpa login | Dialihkan ke `/auth/login` | 41, 42 |
| 9 | Refresh dashboard | Tetap login | 39b |
| 10 | Logout lalu buka dashboard | Session berakhir, dialihkan ke login | 43, 43b |
| 11 | Route tak terdaftar | 404 | 46 |
| 12 | Role `user` buka `admin/kelola` | 403; admin bisa membuka | 47, 48, 49 |

Catatan pengujian: untuk skenario 3 atribut `minlength` dihapus lewat inspect element supaya
validasi server-side yang teruji (bukan validasi browser). Akun `siti@example.com` didaftarkan dengan
field tambahan `role=admin` pada form dan tetap berole `user` (lihat screenshot 37 dan 49).

### 12.1 Struktur direktori dan kode
**Struktur direktori setelah Praktikum 11**

![Struktur P11](screenshots/25_struktur_direktori_p11.png)

**`Database.php` — method baru `findUserByEmail()` dan `registerUser()`**

![Database](screenshots/26_kode_database_auth.png)

**`Auth.php`**

![Auth](screenshots/27_kode_class_auth.png)

**`index.php` — `session_start()` di awal dan pemuatan Auth**

![index awal](screenshots/28a_kode_index_session.png)

**`index.php` — whitelist route dan proteksi**

![index route](screenshots/28_kode_router_index_p11.png)

**`module/auth/register.php`**

![register](screenshots/29_kode_register.png)

**`module/auth/login.php`**

![login](screenshots/30_kode_login.png)

**`module/auth/logout.php`**

![logout](screenshots/31_kode_logout.png)

**`template/sidebar.php`**

![sidebar](screenshots/32_kode_sidebar_p11.png)

### 12.2 Registrasi
**Form registrasi** (menu sidebar saat belum login: Login dan Registrasi)

![Form registrasi](screenshots/33_register_form_tampil.png)

**Data tidak valid** (nama hanya spasi)

![Data tidak valid](screenshots/34_register_data_tidak_valid.png)

**Password kurang dari 8 karakter**

![Password pendek](screenshots/35_register_password_pendek.png)

**Konfirmasi password tidak sama**

![Konfirmasi beda](screenshots/35b_register_konfirmasi_beda.png)

**Registrasi berhasil**

![Registrasi berhasil](screenshots/36_register_berhasil.png)

**Email sudah terdaftar**

![Email duplikat](screenshots/36b_register_email_duplikat.png)

**Isi tabel `users`: kolom `password_hash` berisi hash, bukan password asli**

![Hash password](screenshots/37_hash_password_database.png)

### 12.3 Login, dashboard, profil, logout
**Login dengan password salah** (pesan umum)

![Login salah](screenshots/38_login_password_salah.png)

**Login berhasil, dashboard terbuka** (nama dan role muncul di header)

![Dashboard](screenshots/39_login_berhasil_dashboard.png)

**Refresh dashboard** (pesan flash hilang, status login tetap)

![Refresh](screenshots/39b_dashboard_setelah_refresh.png)

**Halaman profil** (tugas no. 4)

![Profil](screenshots/40_halaman_profil.png)

**Daftar barang dan tambah barang setelah login** (CRUD Praktikum 10 tetap jalan)

![Daftar barang login](screenshots/44_daftar_barang_setelah_login.png)

![Tambah barang login](screenshots/45_tambah_barang_setelah_login.png)

**Logout** (kembali ke halaman login, menu berubah lagi)

![Logout](screenshots/43_logout_berhasil.png)

**Dashboard dibuka lagi setelah logout** (dialihkan ke login)

![Setelah logout](screenshots/43b_dashboard_setelah_logout.png)

### 12.4 Akses tanpa login
Dashboard tanpa login (alamat akhir `/auth/login`)

![Dashboard tanpa login](screenshots/41_akses_dashboard_tanpa_login.png)

Tambah barang tanpa login

![Tambah tanpa login](screenshots/42_akses_tambah_barang_tanpa_login.png)

Daftar barang tetap publik

![Daftar publik](screenshots/42b_daftar_barang_publik.png)

### 12.5 Route tidak terdaftar dan role
**404 untuk route tak terdaftar**

![404](screenshots/46_route_tidak_terdaftar_404.png)

**Role `user` membuka `admin/kelola` → 403**

![403](screenshots/47_role_user_ditolak_403.png)

**Role akun uji diatur lewat SQL** (bukan lewat form registrasi)

![Update role](screenshots/48_update_role_admin_database.png)

**Admin membuka `admin/kelola`** (menu Kelola Pengguna muncul)

![Admin kelola](screenshots/49_admin_kelola_berhasil.png)

---

## 13. Kendala dan Solusi (Praktikum 11)
| Kendala | Penyebab | Solusi |
|---|---|---|
| Contoh modul memakai `/Lab10Web/...` dan route `artikel/...` | Folder project saya `lab10_php_oop` dan modulnya `barang` | URL redirect diambil dari `base_url` (`config.php`), route disesuaikan menjadi `barang/...` |
| Halaman `latihan/user_input.php` error saat simpan user | Kolom `password_hash` sekarang `NOT NULL`, sedangkan `insertUser()` lama tidak mengirim password | `insertUser()` menerima hash, form latihan diberi field password, dan data uji lama dihapus saat migrasi |
| Pesan 403 muncul di dalam layout yang rusak (tanpa footer) | `requireRole()` memanggil `exit` setelah header template sudah tercetak | Pemeriksaan login/role dipindah ke router sebelum `include header.php`, modul admin tetap memanggil `requireRole()` sebagai pemeriksaan kedua |
| Input email tampil kecil dan tidak seperti field lain | CSS `.input` hanya mencakup `type=text/number/...`, belum `type=email` | Selector `input[type=email]` ditambahkan di `style.css` |
| Admin tidak boleh dibuat lewat registrasi | Jika role ikut dari form, siapa pun bisa jadi admin | `registerUser()` mengisi `role = 'user'` di server; admin hanya lewat `UPDATE` di database |
>>>>>>> origin/main
