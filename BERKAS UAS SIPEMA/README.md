# README SIPEMA

## Sistem Informasi Pengeluaran Mahasiswa

### 1. Deskripsi Aplikasi
SIPEMA (Sistem Informasi Pengeluaran Mahasiswa) adalah aplikasi berbasis web untuk mencatat dan mengelola pengeluaran mahasiswa.

### 2. Teknologi yang Digunakan
- PHP
- CodeIgniter 3
- MySQL
- Bootstrap 5
- HTML, CSS, dan JavaScript
- XAMPP

### 3. Fitur Aplikasi
- Menampilkan daftar pengeluaran.
- Menambahkan data pengeluaran.
- Mengedit data pengeluaran.
- Menghapus data dengan konfirmasi.
- Validasi input.
- Notifikasi keberhasilan proses.

### 4. Database
Nama database: `sipema_db`

Tabel utama: `pengeluaran`

Kolom:
- id
- tanggal
- kategori
- keterangan
- nominal

### 5. Instalasi
1. Instal XAMPP.
2. Jalankan Apache dan MySQL.
3. Letakkan folder SIPEMA di dalam folder `htdocs`.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Buat database `sipema_db` atau gunakan database yang sudah tersedia.
6. Impor file database `sipema_db.sql`.

### 6. Konfigurasi Database
Buka file `application/config/database.php`.

Sesuaikan hostname, username, password, dan nama database dengan konfigurasi MySQL pada komputer.

### 7. Cara Menjalankan
1. Aktifkan Apache dan MySQL.
2. Buka browser.
3. Masukkan alamat:

`http://localhost/SIPEMA/index.php/pengeluaran`

4. Halaman SIPEMA akan ditampilkan.

### 8. Struktur MVC
- Model: Mengelola data database.
- View: Menampilkan antarmuka aplikasi.
- Controller: Mengatur alur aplikasi.

### 9. Keterangan
Aplikasi SIPEMA dibuat untuk memenuhi tugas Ujian Akhir Semester dengan menggunakan CodeIgniter 3, Bootstrap, dan MySQL. Pengembangan dibantu menggunakan referensi dan bantuan AI.