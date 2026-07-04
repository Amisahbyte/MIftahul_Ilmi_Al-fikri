# Website Al-Hidayah — Panduan Instalasi

## Struktur Folder
```
al-hidayah/
├── index.html          ← Halaman utama
├── css/style.css        ← Semua styling
├── js/main.js            ← Interaktivitas (tab, validasi form, animasi)
└── php/
    ├── config.php        ← Konfigurasi koneksi database
    ├── database.sql      ← Struktur tabel database
    └── register.php      ← Pemroses formulir pendaftaran
```

## Cara Menjalankan (Wajib Pakai Server PHP)

Karena ada formulir pendaftaran berbasis PHP, website ini **tidak bisa** dibuka langsung dengan double-click file `index.html`. Harus dijalankan lewat server PHP. Pilih salah satu cara:

### Opsi A — XAMPP / Laragon (paling mudah, untuk Windows)
1. Install [XAMPP](https://www.apachefriends.org/) atau [Laragon](https://laragon.org/).
2. Salin folder `al-hidayah` ke folder `htdocs` (XAMPP) atau `www` (Laragon).
3. Buka phpMyAdmin → buat database baru dengan mengimpor file `php/database.sql`.
4. Buka browser ke `http://localhost/al-hidayah/`.

### Opsi B — PHP built-in server (cepat, untuk testing)
1. Pastikan PHP dan MySQL sudah terinstall di komputer.
2. Buat database dengan menjalankan `php/database.sql` di MySQL/phpMyAdmin.
3. Dari terminal, masuk ke folder proyek lalu jalankan:
   ```
   php -S localhost:8000
   ```
4. Buka `http://localhost:8000` di browser.

## Konfigurasi Database
Edit `php/config.php` dan sesuaikan dengan kredensial database Anda:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'al_hidayah');
define('DB_USER', 'root');
define('DB_PASS', '');
```

## Yang Bisa Disesuaikan
- **Isi teks & program kelas**: edit langsung di `index.html` (cari bagian `<!-- ============ PROGRAM ============ -->`).
- **Warna**: ubah variabel di bagian atas `css/style.css` (`:root { --color-emerald: ...; }`).
- **Nomor WhatsApp & kontak**: bagian footer di `index.html`.
- **Data pendaftaran**: tersimpan di tabel `pendaftaran` pada database `al_hidayah` — bisa dilihat lewat phpMyAdmin.

## Catatan Keamanan
- `register.php` sudah memvalidasi semua input di sisi server (tidak hanya mengandalkan validasi JavaScript) dan menggunakan *prepared statements* (PDO) untuk mencegah SQL injection.
- Saat sudah online ke hosting publik, ganti `DB_PASS` dengan password yang kuat dan jangan biarkan `display_errors` aktif.
