# Wisata Majalengka — PHP Native

MVP sistem informasi dan booking wisata berbasis PHP native, MySQL, HTML, CSS, dan JavaScript.

## Struktur folder

- `index.php` — front controller dan routing sederhana
- `config/` — konfigurasi aplikasi dan koneksi database
- `app/controllers/` — proses autentikasi, booking, dan admin
- `app/views/` — tampilan publik, user, dan admin
- `public/` — CSS dan JavaScript aplikasi
- `database/` — schema dan data awal
- `assets/img/` — gambar destinasi lama
- `assets/uploads/` — bukti pembayaran dan gambar yang diunggah

## Cara menjalankan

1. Pastikan XAMPP/Laragon aktif dan ekstensi PHP `pdo_mysql` serta `fileinfo` aktif.
2. Letakkan folder ini di `htdocs` atau folder web server.
3. Periksa username/password MySQL pada `config/config.php`.
4. Buka `http://localhost/TUGAS%201/setup.php` satu kali.
5. Hapus `setup.php` setelah setup berhasil.
6. Buka `http://localhost/TUGAS%201/`.

Akun admin awal:

- Email: `admin@wisatamajalengka.test`
- Password: `admin123`

## Booking tanpa akun

Wisatawan tidak perlu registrasi atau login. Mereka dapat memilih destinasi, mengisi nama, email, nomor telepon, tanggal kunjungan, dan jumlah tiket. Setelah booking dibuat, sistem memberikan kode booking yang digunakan untuk melihat detail dan mengunggah bukti pembayaran.

Jika database sudah pernah dibuat menggunakan schema versi lama, jalankan juga file berikut melalui phpMyAdmin:

```text
database/migration_guest_booking.sql
```

Untuk instalasi database baru, gunakan file gabungan:

```text
database/wisata_majalengka.sql
```

Untuk produksi, segera ganti password admin dan gunakan HTTPS.
