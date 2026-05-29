<?php
require_once '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validasi
    if (empty($full_name) || empty($email) || empty($username) || empty($password)) {
        header("Location: register.php?error=Semua field harus diisi");
        exit;
    }

    if (strlen($username) < 3) {
        header("Location: register.php?error=Username minimal 3 karakter");
        exit;
    }

    if (strlen($password) < 6) {
        header("Location: register.php?error=Password minimal 6 karakter");
        exit;
    }

    if ($password !== $confirm_password) {
        header("Location: register.php?error=Password tidak cocok");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.php?error=Format email tidak valid");
        exit;
    }

    // Cek username sudah ada
    $check_username = mysqli_query($koneksi, "SELECT id FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check_username) > 0) {
        header("Location: register.php?error=Username sudah digunakan");
        exit;
    }

    // Cek email sudah ada
    $check_email = mysqli_query($koneksi, "SELECT id FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check_email) > 0) {
        header("Location: register.php?error=Email sudah terdaftar");
        exit;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Insert ke database
    $query = "INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, 'user')";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $hashed_password, $full_name);

    if (mysqli_stmt_execute($stmt)) {
        // Redirect ke login dengan pesan sukses
        header("Location: login.php?success=Akun berhasil dibuat! Silakan login");
        exit;
    } else {
        header("Location: register.php?error=Terjadi kesalahan saat pendaftaran: " . mysqli_error($koneksi));
        exit;
    }
} else {
    header("Location: register.php");
    exit;
}
?>
