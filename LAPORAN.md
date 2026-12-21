<<<<<<< HEAD
# Laporan Praktikum 10 — PHP OOP dan Framework Modular
=======
# Laporan Praktikum 10 dan 11 — PHP OOP, Framework Modular, serta Autentikasi dan Manajemen Sesi
>>>>>>> origin/main

**Nama:** Abi Ikhsan Maulana | **NIM:** 312510270 | **Prodi:** Teknik Informatika | **Kampus:** Universitas Pelita Bangsa

## A. Ringkasan Pengerjaan
| Bagian modul | Hasil | File |
|---|---|---|
| 2.2 Class Mobil | Dua object dari satu class, ganti warna tidak memengaruhi object lain | `latihan/mobil.php` |
| Latihan 1 | Class `Mahasiswa` + 3 object independen | `latihan/mahasiswa.php` |
| 4. Class Form | Field text, password, textarea, select, radio, checkbox (+ number, date, file, hidden) | `class/Form.php` |
| Latihan 2 | Field tanggal lahir (date), `required`, nilai default, halaman penerima POST dengan escaping | `latihan/form_input.php` |
| 5. Class Database | Koneksi MySQLi, prepared statement, baca/insert/hapus | `class/Database.php`, `config.php` |
| Latihan 3 | Uji koneksi, `getAllUsers`, `insertUser`, `deleteUser` | `latihan/tes_koneksi.php`, `latihan/user_input.php` |
| 6. Integrasi Form + Database | Form menghasilkan input, Database menyimpan, validasi di halaman | `latihan/user_input.php` |
| 7–9. Kerangka modular + routing | Front controller, whitelist route, template, `.htaccess`, 404 | `index.php`, `module/`, `template/`, `.htaccess` |
| 10. Tugas Integrasi Utama | CRUD `data_barang` (Praktikum 8) dipindah ke modul `barang` | `module/barang/*` |
| Pengayaan A | Class `Produk` (visibility private + method) | `latihan/produk.php` |
| Pengayaan B/C | Validasi server-side, pesan error tanpa menghilangkan input, uji tanda kutip | `module/barang/helper.php` |

Korelasi dengan Praktikum 8 dijelaskan pada tabel perbandingan di `README.md` bagian 1.

## B. Jawaban Pertanyaan Pemahaman

**1. Perbedaan class dan object dengan contoh.**
Class adalah cetak biru yang mendefinisikan property dan method; object adalah instance nyata dari class itu. `class Mobil {...}` adalah class, sedangkan `$mobilA = new Mobil()` dan `$mobilB = new Mobil("Hijau", "Toyota", 250000000)` adalah dua object dengan data berbeda.

**2. Fungsi constructor dan kapan `__construct()` dijalankan.**
Constructor menginisialisasi object (mengisi property awal). Ia dijalankan otomatis tepat saat object dibuat dengan `new`, mis. `new Mobil("Hijau", "Toyota", 250000000)` langsung mengisi warna, merk, dan harga.

**3. Perbedaan public, private, protected.**
`public` dapat diakses dari dalam maupun luar class; `private` hanya dari class yang mendeklarasikannya; `protected` dari class itu sendiri dan class turunannya. Pada `Mobil`, property dibuat `private` sehingga perubahan hanya lewat method seperti `gantiWarna()`.

**4. Fungsi `$this`.**
`$this` adalah referensi ke object yang sedang menjalankan method, dipakai mengakses property/method milik object itu sendiri, mis. `$this->warna = $warnaBaru`.

**5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**
File class hanya berisi *deklarasi* (definisi) class dan tidak membuat object maupun mencetak output. Class baru bekerja setelah file dimuat dengan `require_once` dan object dibuat lewat `new`. Karena itu file yang sama bisa dipakai banyak halaman.

**6. Alur penggunaan class Form dari object hingga tampil.**
(1) `require_once 'class/Form.php'`; (2) `$form = new Form($action, $labelSubmit)`; (3) `$form->addField(...)` untuk tiap field (nama, label, tipe, opsi, atribut); (4) opsional `setValues()`/`setErrors()` untuk isi ulang dan pesan error; (5) `$form->displayForm()` di dalam HTML untuk mencetak form.

**7. Tanggung jawab class Database.**
Mengelola koneksi ke database dan seluruh operasi data (query, baca, insert, update, delete) sehingga halaman aplikasi tidak menulis SQL/koneksi sendiri, serta menangani kegagalan koneksi.

**8. Mengapa konfigurasi koneksi dipisahkan dari class Database?**
Agar kredensial dan nama database dapat diganti per lingkungan (lokal/produksi) tanpa mengubah kode class, class tetap reusable, dan `config.php` bisa dikecualikan dari repository publik.

**9. Perbedaan module dan template.**
Module adalah halaman/fitur aplikasi yang dikelompokkan per topik (`module/barang/`: index, tambah, ubah, hapus). Template adalah komponen layout bersama (header, sidebar, footer) yang membungkus konten semua module.

**10. Fungsi `index.php` sebagai front controller.**
Menjadi satu-satunya pintu masuk: memuat class library, memulai session, membaca path URL, memilih route (whitelist), memasang template, menjalankan modul, dan menampilkan 404 bila route tidak ada.

**11. Bagaimana `.htaccess` meneruskan URL ke `index.php`?**
`RewriteCond %{REQUEST_FILENAME} !-f` dan `!-d` memastikan hanya URL yang bukan file/folder nyata yang ditulis ulang. `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` meneruskannya ke `index.php/<path>` (dibaca sebagai `PATH_INFO`) dengan query string dipertahankan (`QSA`).

**12. Mengapa router perlu whitelist route?**
Agar hanya route yang terdaftar yang dapat dijalankan. Bila path file dibentuk langsung dari input URL, penyerang dapat memanggil file yang tidak direncanakan (mis. `../config`). Dengan whitelist, input yang tidak dikenal berakhir di 404.

**13. Risiko SQL injection dan bantuan prepared statement.**
Bila input digabung ke string SQL, penyerang dapat menyisipkan perintah SQL (mis. `'; DROP TABLE users;--`) sehingga data bocor, berubah, atau terhapus. Prepared statement memisahkan *struktur query* dari *data*: nilai dikirim terpisah lewat `bind_param`, sehingga selalu diperlakukan sebagai data. Terbukti pada pengujian: nama `Robert'); DROP TABLE users;--` tersimpan sebagai teks biasa dan tabel `users` tetap utuh (lihat screenshot 10 dan 24).

**14. Alur request browser hingga konten modul tampil.**
Browser meminta `/lab10_php_oop/barang/tambah` → Apache menjalankan `.htaccess` dan menulis ulang ke `index.php/barang/tambah` → `index.php` memuat class library dan mengambil path → mencocokkan `barang/tambah` dengan whitelist → memuat `template/header.php` (+ sidebar) → menjalankan `module/barang/tambah.php`, yang memakai `Form` dan `Database` → memuat `template/footer.php` → HTML dikirim ke browser.

## C. Pembuktian Latihan 3 No. 6 (input tidak boleh langsung digabung ke SQL)
Input yang digabung ke string SQL dianggap sebagai bagian dari perintah, sehingga dapat diubah artinya oleh pengguna (SQL injection). Dengan prepared statement, perintah SQL dikompilasi dahulu dengan placeholder `?`, lalu data diikat sebagai parameter bertipe — isi input tidak pernah ditafsirkan sebagai SQL. Hal yang sama berlaku untuk output: `htmlspecialchars` mencegah XSS saat data dicetak ulang.
<<<<<<< HEAD
=======


---

# Praktikum 11 — Autentikasi dan Manajemen Sesi PHP

Praktikum 11 dikerjakan pada project Praktikum 10 yang sama (`lab10_php_oop`), tanpa membuat aplikasi baru.
CRUD barang, class `Form`, class `Database`, template, dan routing whitelist tetap dipakai.

## D. Ringkasan Pengerjaan
| Bagian modul | Hasil | File |
|---|---|---|
| 4. Persiapan database | Kolom `password_hash` dan `role` ditambahkan, email unik | `sql/database.sql`, `sql/migrasi_praktikum11.sql` |
| 5. Perluasan Database | `findUserByEmail()` dan `registerUser()` | `class/Database.php` |
| 6. Class Auth | `check`, `user`, `requireLogin`, `requireRole` | `class/Auth.php` |
| 7. Front controller | `session_start()` paling awal, route auth/dashboard masuk whitelist, `protectedRoutes` | `index.php` |
| 8. Registrasi | Validasi server, email unik, `password_hash()` | `module/auth/register.php` |
| 9. Login | `password_verify()`, `session_regenerate_id(true)`, pesan gagal umum | `module/auth/login.php` |
| 10. Dashboard + logout | Dashboard terproteksi, session dan cookie dihapus saat logout | `module/dashboard/index.php`, `module/auth/logout.php` |
| 11. Navigasi | Menu berbeda untuk tamu dan pengguna login | `template/sidebar.php` |
| 12.2 Pengayaan role | Route `admin/kelola` hanya untuk role `admin` | `module/admin/kelola.php`, `index.php` |
| 13. Tugas 1-7 | Lihat tabel berikut | |

| Tugas | Status |
|---|---|
| 1. Integrasi ke project P10, CRUD/Form/Database/template/routing dipertahankan | Selesai |
| 2. Menu login dan registrasi saat belum login | Selesai (sidebar) |
| 3. Tambah, ubah, hapus hanya setelah login | Selesai (`barang/tambah`, `barang/ubah`, `barang/hapus` di `$protectedRoutes`) |
| 4. Halaman profil dari session | Selesai (`profil/index`) |
| 5. Aturan role admin untuk satu route | Selesai (`admin/kelola`) |
| 6. Role admin tidak bisa dipilih saat registrasi | Selesai (role dikunci `user` di `registerUser()`) |
| 7. README diperbarui | Selesai (bagian 11-13 README) |

Bagian yang disesuaikan dari Praktikum 10 agar cocok dengan modul 11: `session_start()` dipindah ke
awal `index.php`, tabel `users` ditambah kolom autentikasi (sehingga `insertUser()` dan
`latihan/user_input.php` ikut disesuaikan), serta template header/sidebar.

## E. Pengujian
Hasil 12 skenario dan screenshot-nya ada di **README.md bagian 12**. Semua skenario berjalan sesuai hasil yang diharapkan modul.

## F. Jawaban Pertanyaan Pemahaman (Praktikum 11)

**1. Perbedaan autentikasi dan otorisasi.**
Autentikasi memastikan *siapa* pengguna itu (mis. memeriksa email dan password saat login). Otorisasi menentukan *apa yang boleh* dilakukan pengguna yang sudah dikenal (mis. hanya yang sudah login boleh membuka dashboard, hanya admin boleh membuka `admin/kelola`). Autentikasi terjadi dulu, baru otorisasi.

**2. Mengapa password tidak boleh disimpan sebagai teks biasa?**
Kalau database bocor atau dibaca orang yang tidak berhak (termasuk admin database), semua password langsung terbaca. Karena banyak orang memakai password yang sama di banyak situs, kebocoran itu merembet ke akun lain. Dengan hash, yang tersimpan hanya representasi satu arah sehingga password asli tidak bisa dibaca langsung.

**3. Perbedaan `password_hash()` dan `password_verify()`.**
`password_hash($password, PASSWORD_DEFAULT)` membuat hash (lengkap dengan salt dan algoritma) yang disimpan di database, dipakai saat registrasi. `password_verify($password, $hash)` membandingkan password yang diketik dengan hash tersimpan dan mengembalikan `true/false`, dipakai saat login. Hash yang sama password tidak akan identik tiap kali dibuat karena salt-nya acak, jadi tidak bisa dibandingkan dengan `==`.

**4. Fungsi `session_start()` dan mengapa dipanggil sebelum output.**
`session_start()` memulai atau melanjutkan session: PHP membaca cookie `PHPSESSID`, lalu memuat `$_SESSION` milik pengguna itu. Fungsi ini mengirim header cookie, sedangkan header HTTP harus dikirim sebelum isi halaman. Kalau sudah ada output (HTML, spasi, BOM), muncul error *headers already sent*. Karena itu di project ini `session_start()` ada di baris pertama `index.php`.

**5. Mengapa `session_regenerate_id(true)` dipanggil setelah login?**
Untuk mencegah *session fixation*: penyerang bisa menanamkan session ID yang sudah ia ketahui sebelum korban login. Dengan membuat ID baru setelah login (dan menghapus yang lama lewat parameter `true`), ID yang diketahui penyerang tidak berlaku lagi.

**6. Data apa yang layak disimpan ke session?**
Data identitas non-sensitif yang dibutuhkan antar halaman: `id`, `nama`, `email`, dan `role`. Password maupun `password_hash` tidak boleh disimpan di session. Data yang sering berubah atau besar lebih baik diambil dari database saat dibutuhkan.

**7. Mengapa route dashboard harus diperiksa di sisi server?**
Semua yang ada di sisi browser bisa dilihat dan dimanipulasi pengguna. Siapa pun bisa mengetik URL `/dashboard/index` langsung atau mengirim request lewat tools seperti curl. Hanya pemeriksaan di server (`Auth::requireLogin()` di router) yang benar-benar menentukan akses.

**8. Perbedaan menyembunyikan menu dan membatasi akses route.**
Menyembunyikan menu hanya mengatur tampilan; halaman tetap bisa dibuka kalau URL-nya diketahui. Membatasi akses route berarti server menolak request (redirect ke login atau 403) bila syaratnya tidak terpenuhi. Di project ini keduanya dipakai: menu admin hanya muncul untuk admin, tetapi yang mengamankan tetap `requireRole('admin')`.

**9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?**
Jika role bisa dipilih atau ikut dikirim dari form, siapa pun dapat mendaftar sebagai admin dan mengambil alih aplikasi. Karena itu `registerUser()` selalu mengisi `user` dan tidak membaca field `role` dari POST. Akun admin dibuat dengan mengubah role lewat database. Hal ini diuji dengan mengirim field `role=admin` saat registrasi: akun tetap berole `user`.

**10. Alur login hingga dashboard ditampilkan.**
(1) Browser membuka `/auth/login` dan mengirim email + password lewat POST. (2) `index.php` (sudah memanggil `session_start()`) mencocokkan route `auth/login` dengan whitelist dan menjalankan `login.php`. (3) `Database::findUserByEmail()` mengambil akun dengan prepared statement. (4) `password_verify()` membandingkan password dengan `password_hash` di database. (5) Jika cocok: `session_regenerate_id(true)`, lalu `$_SESSION["user"]` diisi `id`, `nama`, `email`, `role`. (6) Pengguna diarahkan ke `/dashboard/index`. (7) Router melihat `dashboard/index` ada di `$protectedRoutes`, memanggil `Auth::requireLogin()` yang lolos karena `$_SESSION["user"]` ada. (8) Template dan `module/dashboard/index.php` dijalankan dan dashboard tampil. Bila gagal pada langkah 4, halaman login ditampilkan lagi dengan pesan umum.
>>>>>>> origin/main
