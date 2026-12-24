# A Little Place for You — PHP

## Cara menjalankan
1. Install XAMPP.
2. Salin folder `love-website` ke dalam folder `htdocs`.
3. Jalankan Apache dari XAMPP.
4. Buka `http://localhost/love-website/` di browser.

## Login
Kode awal: `sayang123`

Untuk mengganti kode:
- Buka `config/password.php`.
- Ganti `sayang123` dengan kode baru di dalam `password_hash('KODE_BARU', PASSWORD_DEFAULT)`.
- Contoh: `$secret_code_hash = password_hash('rahasia2026', PASSWORD_DEFAULT);`

## Menambahkan foto dan musik
- Masukkan tiga foto ke `assets/images/` dengan nama `foto1.jpg`, `foto2.jpg`, dan `foto3.jpg`.
- Masukkan file musik MP3 ke `assets/music/` dengan nama `lagu.mp3`.
- Edit caption foto dan isi surat langsung di file `memories.php` dan `letter.php`.

## Catatan
Website ini adalah template awal. Sebelum dipublikasikan ke internet, gunakan HTTPS, batasi percobaan login, dan jangan memakai kode yang mudah ditebak.
