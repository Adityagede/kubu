# Kubu Tropis

Salinan migrasi website builder Kubu Tropis untuk Laravel 13 dan PHP 8.3+. Tema Blade dan aset dari ketiga tema lama tersedia di salinan ini.

## Pratinjau lokal di Windows

Dari folder proyek, jalankan:

    .\Start-Demo.ps1

Buka http://127.0.0.1:8313. Demo menjalankan Laravel dan API data contoh di 127.0.0.1. Tekan Ctrl+C untuk menghentikan keduanya. Gunakan -Port dan -ApiPort bila port bawaan sudah dipakai.

Data contoh mencakup beranda, kamar contoh, fasilitas, galeri, dan kontak. Tautan pemesanan mengarah ke halaman simulasi lokal. Pengiriman formulir kontak dinonaktifkan dalam demo.

## Dependensi

PHP perlu ekstensi GD. Jika GD belum aktif di php.ini, pada Windows bisa diaktifkan khusus untuk perintah terkait:

    php -d extension=gd C:\ProgramData\ComposerSetup\bin\composer.phar install
    php -d extension=gd artisan test

Sesuaikan alamat composer.phar dengan instalasi Composer Anda. Tema lama memakai aset langsung dari public/. Tidak perlu membuat bundel Vite untuk pratinjau.

## Konfigurasi GuestPro

Untuk menguji integrasi asli, isi .env lokal dengan BASE_API_URL, MERCHANT_ID, dan pengaturan booking staging yang diberikan pengelola. Gunakan .env.example sebagai acuan. Pratinjau tidak memerlukan database untuk halaman publik yang ditampilkan.
