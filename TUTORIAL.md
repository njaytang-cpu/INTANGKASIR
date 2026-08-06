# 🛒 Tutorial Aplikasi Kasir Ceria (PHP Native + MySQL)

Aplikasi kasir lengkap dengan 2 role (**Admin** & **Kasir**), dibuat pakai
PHP native (tanpa framework) dan MySQL. Ikuti langkah di bawah dari awal
sampai aplikasi bisa dipakai.

---

## 1. Kebutuhan (Prasyarat)

- **XAMPP** (atau Laragon/MAMP) yang sudah terpasang Apache + MySQL + PHP ≥ 7.4
- Browser (Chrome/Firefox)

---

## 2. Salin Folder Project

1. Ekstrak folder `kasir_app` ini.
2. Salin (copy-paste) seluruh folder `kasir_app` ke dalam folder `htdocs` XAMPP.
   - Windows: `C:\xampp\htdocs\kasir_app`
   - Mac/Linux: `/Applications/XAMPP/htdocs/kasir_app` atau `/opt/lampp/htdocs/kasir_app`
3. Pastikan strukturnya seperti ini:

```
htdocs/
└── kasir_app/
    ├── assets/
    ├── config/
    ├── database/
    ├── includes/
    ├── kasir/
    ├── produk/
    ├── riwayat/
    ├── struk/
    ├── user/
    ├── index.php
    ├── login.php
    ├── logout.php
    └── proses_login.php
```

---

## 3. Buat Database

1. Jalankan **XAMPP Control Panel**, start **Apache** dan **MySQL**.
2. Buka browser, akses **phpMyAdmin**: `http://localhost/phpmyadmin`
3. Klik menu **Import** di bagian atas.
4. Klik **Choose File**, pilih file `database/kasir_db.sql` dari folder project.
5. Klik tombol **Go / Import** di bagian bawah. Database `kasir_db` beserta
   4 tabel (`tb_user`, `tb_produk`, `tb_transaksi`, `tb_transaksi_detail`)
   akan otomatis terbuat, lengkap dengan beberapa data contoh produk.

### Isi Password Login (WAJIB, sekali saja)

Karena hash password tidak bisa ditulis manual dengan aman lewat file SQL,
jalankan langkah ini **satu kali** setelah import berhasil:

1. Buka browser ke:
   `http://localhost/kasir_app/database/generate_password.php`
2. Halaman akan menampilkan pesan berhasil dan memberi tahu bahwa:
   - User **admin** → password **admin123**
   - User **kasir1** → password **kasir123**
3. (Opsional tapi disarankan) Setelah itu, hapus file
   `database/generate_password.php` agar tidak bisa diakses lagi oleh orang lain.

---

## 4. Cek Konfigurasi Koneksi

Buka file `config/koneksi.php`. Secara default sudah diatur untuk XAMPP standar:

```php
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "kasir_db";
```

Jika MySQL Anda memakai password root yang berbeda, ubah nilai `$pass` sesuai
konfigurasi masing-masing.

---

## 5. Jalankan Aplikasi

1. Buka browser ke: `http://localhost/kasir_app/login.php`
2. Login dengan salah satu akun berikut:

| Role  | Username | Password  | Akses                                              |
|-------|----------|-----------|-----------------------------------------------------|
| Admin | admin    | admin123  | Semua fitur (produk, user, riwayat, kasir)           |
| Kasir | kasir1   | kasir123  | Hanya transaksi kasir & riwayat transaksi miliknya    |

---

## 6. Alur & Fitur Aplikasi

### a. Dashboard (`index.php`)
Menampilkan ringkasan: jumlah transaksi hari ini, total pendapatan hari ini,
jumlah produk, produk dengan stok menipis, transaksi terbaru, dan produk terlaris.

### b. Data Produk (`produk/`) — khusus Admin
- **Tambah**: form input kode barang, nama, kategori, harga, stok, dan upload gambar.
- **Edit**: ubah data produk, gambar bisa diganti atau dibiarkan.
- **Hapus**: hapus produk dari daftar.
- Pencarian produk berdasarkan nama/kode barang.

### c. Transaksi Kasir (`kasir/index.php`) — Admin & Kasir
1. Klik produk pada grid untuk menambahkannya ke keranjang (bisa juga cari
   dulu lewat kolom pencarian nama/kode barang).
2. Atur jumlah (qty) dengan tombol **+ / -** di keranjang.
3. Sistem otomatis menghitung: **Total Belanja → Pajak 11% → Grand Total**.
4. Masukkan **Uang Dibayar**, kembalian otomatis terhitung.
5. Klik **Checkout & Cetak Struk** — data transaksi tersimpan ke database,
   stok produk otomatis berkurang, dan struk digital terbuka di tab baru
   (bisa langsung di-print).

### d. Riwayat Transaksi (`riwayat/`)
- Admin bisa melihat seluruh transaksi dari semua kasir + hapus transaksi.
- Kasir hanya bisa melihat transaksi miliknya sendiri.
- Ada filter berdasarkan tanggal dan tombol untuk melihat detail/cetak ulang struk.

### e. Kelola User (`user/`) — khusus Admin
CRUD lengkap untuk akun admin/kasir: tambah, edit (termasuk ganti password
atau role), dan hapus (tidak bisa menghapus akun yang sedang login).

---

## 7. Struktur Kode (Ringkas)

```
config/koneksi.php     -> koneksi ke MySQL
includes/auth.php      -> cek_login() & cek_role() untuk proteksi halaman
includes/header.php    -> layout atas + sidebar + topbar (dipakai semua halaman)
includes/sidebar.php   -> menu navigasi (menu beda untuk admin vs kasir)
includes/footer.php    -> penutup layout

produk/  -> CRUD produk + upload gambar
kasir/   -> halaman transaksi (index.php) + proses_transaksi.php (AJAX ke DB)
riwayat/ -> daftar & detail transaksi
user/    -> CRUD user (role admin & kasir)
struk/   -> halaman cetak struk digital

assets/js/pos.js  -> logika keranjang belanja & kalkulasi otomatis (JS murni)
assets/css/style.css -> semua styling (tema ungu-oranye-pink, modern & colorful)
```

Setiap halaman yang butuh login memanggil:
```php
require_once __DIR__ . '/../includes/auth.php';
cek_role(['admin']);        // atau cek_role(['admin','kasir'])
```
Ini yang membuat pembatasan 2 role (admin & kasir) berjalan di seluruh aplikasi.

---

## 8. Tips Pengembangan Lanjutan (Opsional)

- Tambahkan fitur cetak laporan penjualan per periode (harian/bulanan).
- Tambahkan validasi stok minimum dengan notifikasi otomatis.
- Ganti logo & nama toko di `struk/cetak.php` dan `includes/sidebar.php`.
- Untuk keamanan produksi: aktifkan HTTPS, batasi upload file lebih ketat,
  dan pertimbangkan CSRF token pada form.

Selamat mencoba! 🎉
