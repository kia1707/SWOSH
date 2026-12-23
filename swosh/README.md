# SWOSH

SWOSH adalah aplikasi toko online (e-commerce) *streetwear* berbasis web dengan konsep outfit dari kepala sampai kaki. Aplikasi ini dibangun dengan PHP native dan MySQL, serta memiliki dua peran pengguna: **pembeli** dan **penjual**.

## Fitur

**Pengunjung (tanpa login)**
- Melihat katalog dan detail produk
- Mencari produk berdasarkan nama
- Menyaring produk berdasarkan kategori

**Pembeli**
- Daftar dan masuk akun
- Memilih varian (ukuran dan warna)
- Menambah produk ke keranjang atau beli langsung
- Checkout dan unggah bukti transfer
- Melihat riwayat dan status pesanan
- Memperbarui profil, foto, dan password

**Penjual**
- Dashboard ringkasan (jumlah produk, stok, pesanan, dan omzet)
- Menambah, mengubah, dan menghapus produk
- Mengelola varian dan stok
- Melihat bukti transfer dan memperbarui status pesanan
- Menghubungi pembeli lewat WhatsApp
- Memperbarui profil akun

**Kategori produk:** Headwear, Tops, Outerwear, Bottoms, Footwear, Accessories.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP (native, ekstensi mysqli) |
| Database | MySQL / MariaDB |
| Tampilan | HTML, Tailwind CSS (CDN) |
| Font | Plus Jakarta Sans (Google Fonts) |
| Server lokal | XAMPP (PHP 8.2, MariaDB 10.4) |

## Cara Instalasi

1. Pasang [XAMPP](https://www.apachefriends.org/), lalu jalankan **Apache** dan **MySQL**.
2. Salin folder `swosh` ke dalam `C:\xampp\htdocs\`.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`), lalu buat database baru bernama `swosh`.
4. Pilih database `swosh`, buka tab **Import**, lalu pilih file `database/swosh.sql`.
5. Sesuaikan koneksi di `config/koneksi.php`:
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db   = "swosh";
   $port = 3307; // ubah ke 3306 jika MySQL memakai port bawaan
   ```
6. Buka `http://localhost/swosh` di browser.

> Koneksi internet diperlukan agar Tailwind CSS dan Google Fonts dapat dimuat.

## Akun Demo

| Peran | Email | Password |
|---|---|---|
| Penjual | `penjual@gmail.com` | `123456` |

Akun pembeli dapat dibuat lewat menu **Daftar**.

## Struktur Folder

```
swosh/
├── admin/              # Halaman penjual
│   └── layout/         # Header, sidebar, footer
├── config/             # Koneksi database
├── database/           # File SQL
├── pelanggan/          # Keranjang, checkout, pesanan, profil
├── proses/             # Pemrosesan form (login, produk, keranjang, dll.)
├── uploads/            # Foto produk, foto profil, bukti transfer
├── detail_produk.php
├── index.php           # Katalog utama
├── login.php           # Masuk dan daftar
├── logout.php
└── register.php
```

## Struktur Database

| Tabel | Isi |
|---|---|
| `users` | Data akun pembeli dan penjual |
| `produk` | Data produk |
| `produk_varian` | Ukuran, warna, dan stok tiap produk |
| `keranjang` | Isi keranjang pembeli |
| `pesanan` | Data pesanan, bukti transfer, dan status |
| `pesanan_detail` | Rincian barang tiap pesanan |

## Alur Pemesanan

1. Pembeli memilih produk dan varian, lalu memasukkannya ke keranjang.
2. Pembeli mengisi alamat, mentransfer pembayaran, dan mengunggah bukti transfer.
3. Pesanan berstatus **Menunggu Verifikasi**.
4. Penjual memeriksa bukti lalu memperbarui status: **Dikemas**, **Dikirim**, **Selesai**, atau **Dibatalkan**.

## Catatan

Proyek ini dibuat untuk pembelajaran dan dijalankan di server lokal. Sebelum dipakai secara publik, keamanannya perlu ditingkatkan, terutama validasi file unggahan dan penggunaan *prepared statements*.
