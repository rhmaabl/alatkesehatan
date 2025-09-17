# E-commerce Alat Kesehatan

Website e-commerce untuk penjualan alat kesehatan yang dibangun menggunakan PHP, MySQL, dan Bootstrap.

## Fitur Utama

### Untuk Pelanggan
- ✅ Halaman beranda dengan desain modern
- ✅ Sistem registrasi dan login
- ✅ Katalog produk dengan kategori
- ✅ Pencarian dan filter produk
- ✅ Detail produk
- ✅ Keranjang belanja
- ✅ Proses checkout
- ✅ Riwayat pesanan
- ✅ Manajemen profil

### Untuk Admin
- ✅ Dashboard admin dengan statistik
- ✅ Manajemen produk (tambah, edit, hapus)
- ✅ Manajemen kategori
- ✅ Manajemen pesanan
- ✅ Manajemen pengguna
- ✅ Laporan penjualan

## Teknologi yang Digunakan

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Icons**: Font Awesome 6
- **Server**: Apache/Nginx

## Instalasi

### 1. Persyaratan Sistem
- PHP 7.4 atau lebih baru
- MySQL 5.7 atau lebih baru
- Web server (Apache/Nginx)
- Extension PHP: PDO, PDO_MySQL, GD

### 2. Langkah Instalasi

1. **Clone atau download project**
   ```bash
   git clone [repository-url]
   # atau download dan extract ke folder htdocs
   ```

2. **Setup Database**
   - Buat database baru di MySQL
   - Import file `database/schema.sql`
   - Edit konfigurasi database di `config/database.php`

3. **Konfigurasi Database**
   ```php
   // config/database.php
   private $host = "localhost";
   private $db_name = "alatkesehatan_db";
   private $username = "root";
   private $password = "";
   ```

4. **Setup Folder Permissions**
   ```bash
   chmod 755 assets/images/
   chmod 755 assets/images/products/
   chmod 755 logs/
   ```

5. **Akses Website**
   - Buka browser dan akses `http://localhost/alatkesehatan`
   - Login admin: username `admin`, password `admin123`

## Struktur Folder

```
alatkesehatan/
├── admin/                 # Panel admin
│   ├── index.php         # Dashboard admin
│   ├── products.php      # Kelola produk
│   └── product-add.php   # Tambah produk
├── ajax/                 # File AJAX
│   ├── add-to-cart.php
│   ├── update-cart-quantity.php
│   └── remove-from-cart.php
├── assets/               # Asset files
│   ├── css/
│   │   └── style.css     # Custom CSS
│   ├── js/
│   │   └── main.js       # Custom JavaScript
│   └── images/
│       └── products/     # Gambar produk
├── config/
│   └── database.php      # Konfigurasi database
├── database/
│   └── schema.sql        # Database schema
├── includes/
│   └── functions.php     # Fungsi helper
├── index.php             # Halaman beranda
├── login.php             # Halaman login
├── register.php          # Halaman registrasi
├── products.php          # Katalog produk
├── product-detail.php    # Detail produk
├── cart.php              # Keranjang belanja
├── checkout.php          # Proses checkout
├── order-success.php     # Konfirmasi pesanan
├── orders.php            # Riwayat pesanan
├── profile.php           # Profil pengguna
└── logout.php            # Logout
```

## Database Schema

### Tabel Utama
- `users` - Data pengguna
- `categories` - Kategori produk
- `products` - Data produk
- `cart` - Keranjang belanja
- `orders` - Data pesanan
- `order_items` - Item dalam pesanan

## Konfigurasi

### Database
Edit file `config/database.php` untuk mengatur koneksi database:

```php
private $host = "localhost";
private $db_name = "alatkesehatan_db";
private $username = "root";
private $password = "";
```

### Upload Gambar
- Folder `assets/images/products/` harus writable
- Format gambar yang didukung: JPG, PNG, GIF
- Ukuran maksimal: 5MB

## Fitur Keamanan

- ✅ Password hashing dengan PHP password_hash()
- ✅ Input sanitization dan validation
- ✅ SQL injection prevention dengan PDO prepared statements
- ✅ XSS protection dengan htmlspecialchars()
- ✅ Session management
- ✅ Role-based access control

## Demo Data

Database sudah dilengkapi dengan data demo:
- 5 kategori alat kesehatan
- 10 produk contoh
- 1 akun admin (username: admin, password: admin123)

## Browser Support

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

## Kontribusi

1. Fork repository
2. Buat feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## Lisensi

Distributed under the MIT License. See `LICENSE` for more information.

## Kontak

- Email: admin@alatkesehatan.com
- Website: https://alatkesehatan.com

## Changelog

### v1.0.0 (2024-01-01)
- Initial release
- Basic e-commerce functionality
- Admin panel
- User management
- Product management
- Order system
