# Laporan Praktikum 13: Testing, Debugging, Performa, Usability

Abi Ikhsan Maulana (312510270), Teknik Informatika, Universitas Pelita Bangsa

## 1. Lingkungan
Linux (Ubuntu 24), PHP 8.3 built-in server, MariaDB, Chromium (otomatis dengan Playwright), localhost, 45 artikel uji. Sesuaikan jika diuji ulang di XAMPP.

## 2. Hasil pengujian
| ID | Skenario | Diharapkan | Aktual | Status | Bukti |
|---|---|---|---|---|---|
| TC-03 | Akses dashboard tanpa login | Dialihkan ke halaman login | Sesuai | PASS | ![](screenshots/pt13/TC-03.png) |
| TC-02 | Login password salah | Ditolak dengan pesan umum | Sesuai | PASS | ![](screenshots/pt13/TC-02.png) |
| TC-01 | Login valid | Masuk ke dashboard | Sesuai | PASS | ![](screenshots/pt13/TC-01.png) |
| TC-05 | Form artikel kosong | Pesan validasi, data tidak disimpan | Sesuai | PASS | ![](screenshots/pt13/TC-05.png) |
| TC-06 | Tambah artikel | Data tersimpan, HTML tampil sebagai teks | Sesuai | PASS | ![](screenshots/pt13/TC-06.png) |
| TC-07 | Ubah artikel | Perubahan tampil | Sesuai | PASS | ![](screenshots/pt13/TC-07.png) |
| TC-08 | Hapus artikel | Data hilang dari daftar | Sesuai | PASS | ![](screenshots/pt13/TC-08.png) |
| TC-09 | API GET valid | 200 dan JSON | Sesuai | PASS | respons API |
| TC-10 | API ID tidak ada | 404 dengan pesan umum | Sesuai | PASS | respons API |
| TC-04 | Logout lalu kembali | Halaman terlindungi ditolak | Sesuai | PASS | ![](screenshots/pt13/TC-04.png) |
| AJ-01 | Halaman pertama | 10 data dan info halaman | Sesuai | PASS | ![](screenshots/pt13/AJ-01.png) |
| AJ-02 | Berikutnya | Halaman 2 tanpa reload | Sesuai | PASS | ![](screenshots/pt13/AJ-02.png) |
| AJ-03 | Sebelumnya | Kembali ke halaman 1 | Sesuai | PASS | ![](screenshots/pt13/AJ-03.png) |
| AJ-04 | Pencarian cocok | Hanya judul cocok | Sesuai | PASS | ![](screenshots/pt13/AJ-04.png) |
| AJ-05 | Pencarian tidak cocok | Pesan data tidak ditemukan | Sesuai | PASS | ![](screenshots/pt13/AJ-05.png) |
| AJ-07 | Input dikosongkan | Semua data kembali | Sesuai | PASS | ![](screenshots/pt13/AJ-07.png) |
| AJ-06 | Cari dari halaman akhir | Kembali ke halaman 1 | Sesuai | PASS | ![](screenshots/pt13/AJ-06.png) |
| X-01 | Kata kunci khusus % | % dianggap karakter biasa | Sesuai | PASS | ![](screenshots/pt13/X-01.png) |
| X-02 | Halaman di luar rentang | Data kosong, tanpa error | Sesuai | PASS | respons API |
| AJ-08 | Request gagal | Pesan gagal, halaman tetap jalan | Sesuai | PASS | ![](screenshots/pt13/AJ-08.png) |

## 3. Temuan debugging
| Gejala | Penyebab | Perbaikan | Prioritas |
|---|---|---|---|
| /auth/login dan menu artikel 404 ([bukti](screenshots/pt13/sebelum-perbaikan-login.png)) | index.php, sidebar, Database.php kembali ke versi Praktikum 10 | Route, menu, dan method dipulihkan | Tinggi |
| API gagal dimuat di Linux | require `auth.php`, nama file `Auth.php` | Huruf besar disamakan | Tinggi |
| Input email di login tampak beda | CSS tidak mencakup type=email | Ditambah aturan di style.css | Rendah |

Uji ulang setelah perbaikan: tabel pada bagian 2.

## 4. Performa
| Indikator | Login | Daftar artikel |
|---|---|---|
| Jumlah request | 2 | 4 |
| Transferred (byte) | 5093 | 9781 |
| Resource terbesar | style.css | style.css |
| Request terlama | login | index |
| Skor Lighthouse | belum diukur | belum diukur |

Optimasi pagination (median 10 kali muat endpoint):

| | Semua data | 10 per halaman |
|---|---|---|
| Ukuran respons (byte) | 4417 | 1078 |
| Waktu (ms) | 19.8 | 18.9 |

Ukuran respons turun jelas; selisih waktu kecil karena localhost. Rekomendasi lain: cache aset statis, kompres gambar.

## 5. Usability (diisi setelah diuji ke responden)
Tugas: U-01 login, U-02 buka daftar, U-03 tambah, U-04 ubah, U-05 logout.

| Responden | Berhasil (U-01..U-05) | Waktu (detik) | Komentar | Nilai kuesioner 1-6 |
|---|---|---|---|---|
| R1 | | | | |
| R2 | | | | |
| R3 | | | | |

## 6. Rekomendasi dan kesimpulan
Tambahkan token CSRF pada form barang, login, dan registrasi; logout lewat POST. Fungsi utama yang diuji berjalan sesuai harapan; usability belum dapat disimpulkan.
