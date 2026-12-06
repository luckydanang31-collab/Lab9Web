# Lab9Web — Praktikum 9: PHP Modular

## Tujuan Project
Menerapkan modularisasi program PHP (template bersama, library function, whitelist routing, dan refactoring aplikasi CRUD database) ke dalam struktur direktori yang terorganisir.

## Kebutuhan Perangkat
- PHP 8.x (dengan ekstensi PDO / MySQL)
- Web server lokal (XAMPP / Laragon dengan Apache)
- MySQL / MariaDB
- Browser dan editor kode (VS Code)

## Cara Menjalankan Aplikasi
1. Clone atau salin folder `Lab9Web` ke direktori web server (`htdocs/Lab9Web`).
2. Pastikan Apache dan MySQL aktif, lalu sesuaikan kredensial database pada `config/database.php`.
3. Akses melalui browser di `http://localhost/Lab9Web/index.php`.

## Struktur Direktori
- `index.php` — Entry point dan router berbasis whitelist.
- `config/database.php` — Konfigurasi koneksi database.
- `views/` — Layout bersama (`header.php`, `footer.php`), halaman umum, dan `404.php`.
- `helpers/functions.php` — Kumpulan fungsi bantuan dan escaping output.
- `modules/user/` — Halaman CRUD data pengguna (`list.php`, `add.php`, `edit.php`, `delete.php`).
- `assets/css/style.css` — Styling antarmuka aplikasi.

## Daftar Rute
- `dashboard` (`index.php?page=dashboard`)
- `home` (`index.php?page=home`)
- `profil` (`index.php?page=profil`)
- `kontak` (`index.php?page=kontak`)
- `helper` (`index.php?page=helper`)
- `user/list` (`index.php?page=user/list`)
- `user/add` (`index.php?page=user/add`)
- `user/edit` (`index.php?page=user/edit`)
- `user/delete` (`index.php?page=user/delete`)

## Langkah Praktikum & Kendala
1. Menyiapkan struktur folder dan menguji `include` vs `require`.
2. Membuat template `header.php` dan `footer.php` serta halaman multi-halaman.
3. Menyusun fungsi helper di `helpers/functions.php` dan mengujinya di beberapa halaman.
4. Menerapkan router ber-whitelist di `index.php` dan halaman `404.php`.
5. Mengintegrasikan CRUD dari praktikum sebelumnya ke `modules/user/` dan menguji seluruh alur.
6. *Kendala & Solusi:* (Isi kendala aktual yang kamu temui saat praktik, misalnya penyesuaian path aset atau nama kolom tabel database).