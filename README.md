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
