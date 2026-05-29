<?php
// Session check dan management
session_start();

// Function untuk check login
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

// Function untuk get user role
function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

// Function untuk check admin
function isAdmin() {
    return getUserRole() === 'admin';
}

// Function untuk redirect jika belum login
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

// Function untuk redirect jika bukan admin
function requireAdmin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
    if (!isAdmin()) {
        header("Location: user_dashboard.php");
        exit;
    }
}

// Function untuk logout
function logout() {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
