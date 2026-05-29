# Sistem Login & Register Portfolio

Dokumentasi lengkap sistem autentikasi untuk portfolio Zuliansyah Anggara.

## 🚀 Fitur Utama

- ✅ Registrasi user baru
- ✅ Login dengan session
- ✅ Role-based access control (Admin & User)
- ✅ Dashboard untuk user dan admin
- ✅ Manajemen user oleh admin
- ✅ Password hashing dengan BCRYPT
- ✅ Security & validation

## 📁 Struktur File

```
berko/
├── index.html                 # Halaman utama portfolio
├── login.php                  # Halaman login
├── register.php               # Halaman registrasi
├── process_login.php          # Proses login
├── process_register.php       # Proses registrasi
├── session_check.php          # Pengecekan session
├── logout.php                 # Logout
├── user_dashboard.php         # Dashboard user
├── admin_dashboard.php        # Dashboard admin
├── edit_profile.php           # Edit profil user
├── admin_edit_profile.php     # Edit profil admin
├── edit_user.php              # Edit user (admin)
├── view_user.php              # Lihat user (admin)
├── my_portfolio.php           # Portfolio user
├── db_setup.php               # Setup database
└── css/
    └── style.css              # Styling
```

## 🔧 Setup Database

1. Jalankan file `db_setup.php` untuk membuat tabel users:
   ```
   http://localhost/bootstrap-angga/bootstrap-4.6.2-dist/berko/db_setup.php
   ```

2. Database akan membuat:
   - Tabel `users` dengan kolom lengkap
   - Admin user default (username: `admin`, password: `admin123`)

## 📝 Struktur Tabel Users

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    phone VARCHAR(15),
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
```

## 🔐 Admin Default

**Username:** `admin`
**Password:** `admin123`

> ⚠️ Ubah password admin setelah setup pertama kali!

## 🎯 Flow Autentikasi

### User Registration Flow
1. User klik "Register" di navbar
2. Isi form registrasi
3. Validasi di client-side dan server-side
4. Password di-hash dengan BCRYPT
5. Data disimpan ke database
6. Redirect ke login

### User Login Flow
1. User klik "Login" di navbar
2. Masukkan username/email dan password
3. Proses login verifikasi kredensial
4. Session dibuat jika login sukses
5. Redirect ke dashboard sesuai role

## 🛡️ Security Features

- **Password Hashing:** Menggunakan `password_hash()` dengan BCRYPT
- **Session Management:** Menggunakan `$_SESSION`
- **Input Validation:** Server-side validation dengan prepared statements
- **SQL Injection Protection:** Menggunakan prepared statements
- **Session Check:** Semua halaman protected mengecek login status

## 👥 Role-Based Access

### Admin
- Akses dashboard admin
- Lihat daftar semua user
- Edit user data
- Ubah role user
- Hapus user

### User (Regular)
- Akses dashboard user
- Lihat portfolio
- Edit profil sendiri
- Tidak dapat akses admin panel

## 📝 File Penjelasan

### session_check.php
File ini berisi fungsi-fungsi untuk pengecekan session:
- `isLoggedIn()` - Cek apakah user sudah login
- `getUserRole()` - Ambil role user
- `isAdmin()` - Cek apakah user adalah admin
- `requireLogin()` - Redirect jika belum login
- `requireAdmin()` - Redirect jika bukan admin
- `logout()` - Logout user

### login.php
- UI login yang responsive
- Form validation client-side
- Error handling
- Redirect otomatis jika sudah login

### register.php
- UI register yang responsive
- Password strength indicator
- Form validation
- Password confirmation check

### process_login.php
- Verifikasi kredensial
- Password verification dengan `password_verify()`
- Session creation
- Role-based redirect

### process_register.php
- Input validation
- Username & email uniqueness check
- Password hashing
- Database insertion

## 🚀 Cara Menggunakan

### 1. Setup Database
```bash
# Buka di browser
http://localhost/bootstrap-angga/bootstrap-4.6.2-dist/berko/db_setup.php
```

### 2. Registrasi User Baru
- Klik tombol "Register" di navbar
- Isi form dengan data lengkap
- Klik "Daftar"
- Redirect ke login, silakan login

### 3. Login
- Klik tombol "Login" di navbar
- Masukkan username/email dan password
- Klik "Login"
- Akan redirect ke dashboard sesuai role

### 4. Logout
- Di dashboard, klik dropdown profil
- Klik "Logout"
- Session akan dihapus dan redirect ke home

## 🔗 URL Penting

| Halaman | URL |
|---------|-----|
| Home | `index.html` |
| Login | `login.php` |
| Register | `register.php` |
| User Dashboard | `user_dashboard.php` |
| Admin Dashboard | `admin_dashboard.php` |
| DB Setup | `db_setup.php` |

## ⚙️ Konfigurasi Database

Database configuration ada di `../koneksi.php`:
```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "atm_system";
```

Pastikan database `atm_system` sudah ada dan accessible.

## 🎨 Styling

Semua styling ada di `css/style.css` dengan:
- Gradient backgrounds
- Responsive design
- Hover effects
- Mobile-friendly layout

## 📱 Responsive Design

Semua halaman sudah responsive untuk:
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (< 768px)

## 🐛 Troubleshooting

### Tabel users tidak terbuat
- Cek apakah database `atm_system` ada
- Cek koneksi database di `../koneksi.php`
- Jalankan ulang `db_setup.php`

### Login tidak berhasil
- Cek username/email benar
- Cek password benar
- Cek koneksi database

### Session tidak tersimpan
- Cek session php sudah enabled
- Cek folder session permission
- Clear browser cookies

## 📚 Teknologi

- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, Bootstrap 5
- **Security:** BCRYPT Password Hashing

## ✨ Fitur Tambahan yang Bisa Ditambahkan

- [ ] Forgot password feature
- [ ] Email verification
- [ ] Two-factor authentication
- [ ] User activity log
- [ ] Social media login
- [ ] Profile picture upload
- [ ] Change password
- [ ] Remember me feature

## 📞 Support

Untuk pertanyaan atau masalah, silakan hubungi:
- Email: zulangga0808@gmail.com
- Instagram: @zulang_zilong

---

**Created by:** Zuliansyah Anggara
**Last Updated:** 2024
