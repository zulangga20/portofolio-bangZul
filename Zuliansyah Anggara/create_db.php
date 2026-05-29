<?php
// Auto create database jika belum ada
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "atm_system";

// Koneksi ke MySQL tanpa database
$conn = @mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("❌ Gagal terhubung ke MySQL. Pastikan MySQL sudah running!");
}

// Create database
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $db_name";
if (!mysqli_query($conn, $sql_create_db)) {
    die("❌ Gagal membuat database: " . mysqli_error($conn));
}

// Select database
mysqli_select_db($conn, $db_name);

// Create users table
$sql_create_table = "CREATE TABLE IF NOT EXISTS users (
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

if (!mysqli_query($conn, $sql_create_table)) {
    die("❌ Gagal membuat tabel: " . mysqli_error($conn));
}

// Insert admin user
$admin_pass = password_hash("admin123", PASSWORD_BCRYPT);
$sql_insert = "INSERT INTO users (username, email, password, full_name, role) 
               VALUES ('admin', 'admin@portfolio.com', '$admin_pass', 'Administrator', 'admin')
               ON DUPLICATE KEY UPDATE id=id";

mysqli_query($conn, $sql_insert);
mysqli_close($conn);

echo '
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .setup-box {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 500px;
        }
        .success-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 20px;
        }
        .info-box {
            background: #e7f3ff;
            border: 2px solid #667eea;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: left;
        }
        .info-box strong {
            color: #667eea;
        }
        code {
            background: #f4f4f4;
            padding: 3px 8px;
            border-radius: 4px;
            font-family: monospace;
        }
        .btn-next {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            transition: all 0.3s ease;
        }
        .btn-next:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            color: white;
        }
    </style>
</head>
<body>
    <div class="setup-box">
        <div class="success-icon">
            <i class="fa-solid fa-check-circle"></i>
        </div>
        <h2 style="color: #333; margin-bottom: 10px;">✅ Setup Selesai!</h2>
        <p style="color: #666; margin-bottom: 20px;">Database telah berhasil dibuat</p>
        
        <div class="info-box">
            <h5 style="margin-bottom: 15px;">📊 Database Created:</h5>
            <p><strong>Database:</strong> <code>atm_system</code></p>
            <p><strong>Tabel:</strong> <code>users</code></p>
            <p style="margin: 0;"><strong>Admin User:</strong> <code>admin</code> / <code>admin123</code></p>
        </div>

        <p style="color: #666; font-size: 0.9rem; margin: 20px 0;">
            ⚠️ Jangan lupa ubah password admin setelah login pertama kali!
        </p>

        <a href="login.php" class="btn-next">
            <i class="fa-solid fa-right-to-bracket"></i> Lanjut ke Login
        </a>
    </div>
</body>
</html>
';
?>
