# Sentani Fest — Sistem Informasi Festival Danau Sentani

Aplikasi web CodeIgniter 4 + MariaDB + Composer untuk mengelola agenda dan tiket Festival Danau Sentani.
Seluruh data awal adalah data contoh.

## Persyaratan
- PHP 8.2+ (ekstensi: intl, mbstring, mysqli, curl, xml)
- MariaDB/MySQL
- Composer

## Menjalankan
1. `composer install`
2. Impor basis data: `mysql -u root < sentani_fest.sql` (atau lewat phpMyAdmin)
3. Sesuaikan `.env` bila user/password database berbeda
4. `php spark serve` lalu buka http://localhost:8080

## Akun contoh
| Username | Password   | Peran   |
|----------|------------|---------|
| admin    | admin123   | Admin   |
| panitia  | panitia123 | Panitia |
| petugas  | petugas123 | Petugas |

Tanggal acara contoh dibuat relatif terhadap tanggal impor SQL. Impor ulang SQL bila tanggalnya sudah lewat.
Kode tiket contoh untuk uji check-in (acara hari ini): `TKT-D4E5F6A2`.
