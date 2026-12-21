# Laporan Praktikum 13
Abi Ikhsan Maulana (312510270)

## Lingkungan
Ubuntu 24.04, Apache, PHP 8.3.6, MariaDB 10.11, Chromium headless 1280×760, localhost, 47 artikel contoh. Tanggal 21 Desember 2026. Pengujian dijalankan dengan skrip otomatis.

## Hasil pengujian
Screenshot ada di folder `screenshoot pt.13/`.

| ID | Skenario | Hasil aktual | Status |
|---|---|---|---|
| TC-01 | Login valid | Masuk ke dashboard | PASS |
| TC-02 | Password salah | Pesan umum "Email atau password tidak sesuai" | PASS |
| TC-03 | Dashboard tanpa sesi | Dialihkan ke login | PASS |
| TC-04 | Logout lalu Back | Kembali diminta login | PASS |
| TC-05 | Field kosong | Ditolak validasi server | PASS |
| TC-06 | Tambah artikel | Tampil di daftar | PASS |
| TC-07 | Ubah artikel | Judul berubah | PASS |
| TC-08 | Hapus artikel | Hilang dari daftar | PASS |
| TC-09 | API dengan ID valid | 200, JSON | PASS |
| TC-10 | API ID tidak ada | 404, pesan JSON | PASS |
| AJ-01 | Halaman pertama | 10 data, halaman 1 dari 5 | PASS |
| AJ-02 | Berikutnya | Halaman 2 | PASS |
| AJ-03 | Sebelumnya | Halaman 1 | PASS |
| AJ-04 | Pencarian cocok | 9 data | PASS |
| AJ-05 | Pencarian tidak cocok | "Data tidak ditemukan" | PASS |
| AJ-06 | Cari saat di halaman 5 | Kembali ke halaman 1 | PASS |
| AJ-07 | Kata kunci kosong | 47 data | PASS |
| AJ-08 | Request diputus | Pesan gagal tampil | PASS |
| SEC-01 | POST tanpa token CSRF (form dan API) | 403 | PASS |
| SEC-02 | User biasa membuka admin | 403 | PASS |
| EDGE-01 | Kata kunci `%_'"` | 0 data, tanpa error | PASS |
| EDGE-02 | `page=999&per_page=999` | Dibatasi ke halaman 5, 10 data | PASS |

Belum diuji: tampilan data berisi tag HTML (kode memakai `textContent`/escaping) dan kondisi database mati pada tiap endpoint.

## Temuan dan perbaikan
| Gejala / risiko | Penyebab | Perbaikan | Prioritas |
|---|---|---|---|
| Route login dan artikel tidak tersedia | `index.php`, `Database.php`, sidebar, dan SQL masih versi Praktikum 10 | Route, method, menu, dan skema dilengkapi | Tinggi |
| API gagal di Linux | Memuat `auth.php`, nama file `Auth.php` | Huruf besar/kecil disamakan | Tinggi |
| Form artikel rawan CSRF | Token dikirim form tetapi tidak diperiksa | Diperiksa di router | Tinggi |
| Latihan tambah user akan gagal | `password_hash` wajib diisi | Diisi string kosong (tidak bisa dipakai login) | Sedang |
| Daftar artikel bergeser saat dimuat | Tinggi area daftar belum dicadangkan | `min-height` pada `#article-list` | Sedang |

Pengujian ulang setelah perbaikan: tabel di atas, serta halaman latihan Praktikum 10 dan daftar barang terbuka tanpa error. CRUD barang belum diuji ulang.

## Performa
| Indikator | Login | Daftar artikel |
|---|---|---|
| Jumlah request | 2 | 4 |
| Ukuran transfer (byte) | 2.634 | 5.781 |
| Resource terbesar | style.css | artikel-list.js |
| Request paling lambat | style.css (13 ms) | artikel-list.js (17 ms) |
| Lighthouse Performance | 100 | 94, menjadi 100 |

Angka request diambil sebelum optimasi CSS.

| Optimasi daftar artikel | Sebelum | Sesudah |
|---|---|---|
| Skor Lighthouse | 94 | 100 |
| CLS | 0,149 | 0 |
| LCP | 1,2 s | 1,2 s |

Pembanding tambahan: respons `artikel.php` (semua data) 4.463 byte, `artikel-list.php` (10 data) 1.028 byte.

Rekomendasi lanjutan: aktifkan cache dan kompresi untuk CSS/JS.

## Evaluasi usability (diisi setelah diuji ke 3 responden)
Tugas: U-01 login, U-02 buka daftar data, U-03 tambah data, U-04 ubah data, U-05 logout.

| Responden | Tugas berhasil | Waktu (detik) | Kesalahan/komentar |
|---|---|---|---|
| R1 | | | |
| R2 | | | |
| R3 | | | |

Kuesioner (skala 1–5):

| Pernyataan | R1 | R2 | R3 | Rata-rata |
|---|---|---|---|---|
| Navigasi mudah dipahami | | | | |
| Label menu dan tombol jelas | | | | |
| Form mudah dan ada umpan balik | | | | |
| Tugas selesai tanpa banyak bantuan | | | | |
| Tampilan konsisten | | | | |
| Nyaman digunakan | | | | |

## Kesimpulan
Seluruh skenario yang diuji lulus setelah perbaikan. Usability belum dapat disimpulkan sebelum ada data responden.
