# UTS Pemrograman Web Genap 2025/2026 - Sistem Informasi Perpustakaan Abal Abal

Aplikasi ini adalah **Sistem Informasi Perpustakaan Abal Abal** sederhana yang dibangun menggunakan framework Laravel dengan arsitektur MVC (Model-View-Controller). Proyek ini difokuskan pada pemahaman alur *request-response*, sistem *templating* Blade, dan pengiriman data antar halaman menggunakan *request parameter*.

## Identitas Mahasiswa
* **Nama**: Lucky Dio Candra Purnama
* **NIM**: 242410101066
* **Kelas**: Pemrograman Web B

## Fitur Utama
1.  **Simulasi Login**: Mengirimkan data `username` dari form login ke halaman dashboard tanpa database.
2.  **Dashboard**: Menampilkan statistik perpustakaan, sambutan personal sesuai username, dan katalog buku terbaru.
3.  **Pengelolaan Buku**: Menampilkan daftar koleksi buku dalam bentuk tabel menggunakan perulangan `@foreach` dari data array dinamis di Controller.
4.  **Profil Pengguna**: Menampilkan informasi profil admin yang sedang aktif.
5.  **Navigasi Dinamis**: Navbar yang mampu mempertahankan parameter `username` saat berpindah antar halaman.

## Screenshot Web
Berikut adalah tampilan dari aplikasi "Perpustakaan Abal Abal":

### 1. Halaman Login
![Login Screenshot](https://i.postimg.cc/BnV0G4ZB/image.png)

### 2. Dashboard & Katalog
![Dashboard Screenshot](https://i.postimg.cc/FFVXHjsy/image.png)

### 3. Pengelolaan Buku
![Pengelolaan Screenshot](https://i.postimg.cc/t4fLMk2H/image.png)

### 4. Profil Pengguna
![Profile Screenshot](https://i.postimg.cc/C1CXdgYw/image.png)

## Cara Menjalankan Project
1.  Clone repository ini.
2.  Buka terminal dan masuk ke folder project.
3.  Jalankan perintah `composer install`.
4.  Salin file `.env.example` menjadi `.env` dengan perintah `cp .env.example .env`.
5.  Jalankan perintah `php artisan key:generate`.
6.  Jalankan server dengan `php artisan serve`.
7.  Akses aplikasi di `http://127.0.0.1:8000`.
