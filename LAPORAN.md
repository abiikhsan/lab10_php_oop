# Laporan Praktikum 10 — PHP OOP dan Framework Modular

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
