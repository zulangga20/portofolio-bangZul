<?php
// File ini untuk membuat tabel users jika belum ada
require_once '../koneksi.php';

// SQL untuk membuat tabel users
$sql = "CREATE TABLE IF NOT EXISTS users (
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
)";

if (mysqli_query($koneksi, $sql)) {
    echo "Tabel users berhasil dibuat atau sudah ada!";
} else {
    echo "Error: " . mysqli_error($koneksi);
}

// Insert admin default jika belum ada
$check_admin = mysqli_query($koneksi, "SELECT * FROM users WHERE username='admin'");
if (mysqli_num_rows($check_admin) == 0) {
    $admin_password = password_hash("admin123", PASSWORD_BCRYPT);
    $insert_admin = "INSERT INTO users (username, email, password, full_name, role) 
                     VALUES ('admin', 'admin@portfolio.com', '$admin_password', 'Administrator', 'admin')";
    mysqli_query($koneksi, $insert_admin);
    echo "<br>Admin user berhasil dibuat! Username: admin, Password: admin123";
}
?>
