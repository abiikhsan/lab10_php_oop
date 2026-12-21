-- Migrasi tabel users untuk Praktikum 11 (database yang sudah punya data dari Praktikum 10)
USE latihan1;

-- 1. kolom baru; password_hash dibuat NULL dulu karena baris lama belum punya hash
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- 2. baris lama adalah data uji Praktikum 10 (tanpa password), jadi dihapus.
--    Kalau ingin dipertahankan, isi password_hash dengan hasil password_hash() PHP, bukan teks biasa.
DELETE FROM users WHERE password_hash IS NULL;

-- 3. setelah semua baris punya hash, kolom dikunci NOT NULL
ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- 4. email harus unik (sudah UNIQUE dari Praktikum 10; baris ini hanya jika belum ada)
-- ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);

-- Akun admin untuk pengujian: daftar dulu lewat /auth/register, lalu naikkan role-nya
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
