# Sistem Manajemen Data Pegawai

Sistem Manajemen Data Pegawai adalah aplikasi web sederhana untuk mengelola data pegawai menggunakan PHP Native dan PostgreSQL. Aplikasi ini dibuat sebagai proyek portofolio semester 4.

## Fitur

- Login admin
- Dashboard jumlah pegawai
- Menampilkan data pegawai
- Mencari data pegawai berdasarkan nama, NIP, jabatan, atau departemen
- Menambahkan data pegawai
- Melihat detail data pegawai
- Mengedit data pegawai
- Menghapus data pegawai
- Validasi input sederhana
- Koneksi database menggunakan PDO

## Teknologi yang Digunakan

- PHP Native
- PostgreSQL
- Bootstrap 5
- PDO
- Laragon
- pgAdmin

## Struktur Folder

```txt
sistem-manajemen-data-pegawai/
│
├── config/
│   ├── database.php
│   └── database.example.php
│
├── database/
│   └── database.sql
│
├── public/
│   ├── assets/
│   │   └── css/
│   │       └── style.css
│   │
│   ├── pegawai/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── simpan.php
│   │   ├── detail.php
│   │   ├── edit.php
│   │   ├── update.php
│   │   └── hapus.php
│   │
│   ├── index.php
│   ├── login.php
│   ├── logout.php
│   └── dashboard.php
│
├── .gitignore
└── README.md
```

## Database

Nama database yang digunakan: db_pegawai
Tabel yang digunakan

- admin
- pegawai
  File SQL tersedia di: database/database.sql

## Akun Login Default

- Username: admin
- Password: admin123

## Cara Menjalankan Project

1. Clone repository ini
   git clone https://github.com/username/sistem-manajemen-data-pegawai.git
2. Masuk ke folder project
   cd sistem-manajemen-data-pegawai
3. Buat database PostgreSQL dengan nama:
   CREATE DATABASE db_pegawai;
4. Import file SQL dari folder
   database/database.sql
5. Salin file konfigurasi database
   copy config\database.example.php config\database.php
6. Sesuaikan konfigurasi database di file
   config/database.php
7. Jalankan PHP built-in server.
   php -S localhost:8000 -t public
8. Buka browser
   http://localhost:8000

## Catatan

File config/database.php tidak diupload ke GitHub karena berisi konfigurasi sensitif seperti username dan password database.

Gunakan file config/database.example.php sebagai template konfigurasi.
