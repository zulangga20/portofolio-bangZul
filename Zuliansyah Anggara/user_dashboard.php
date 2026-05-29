<?php
require_once 'session_check.php';
requireLogin();

// Cek jika user adalah admin, redirect ke admin dashboard
if (isAdmin()) {
    header("Location: admin_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Portfolio Zuliansyah Anggara</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            font-weight: 700;
        }
        .sidebar {
            min-height: calc(100vh - 80px);
            background: #fff;
            border-right: 1px solid #eee;
            padding: 20px;
        }
        .sidebar .nav-link {
            color: #666;
            margin-bottom: 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #f0f0f0;
            color: #667eea;
            font-weight: 600;
        }
        .main-content {
            padding: 30px;
        }
        .user-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .user-card .user-avatar {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 15px;
        }
        .info-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-left: 4px solid #667eea;
        }
        .info-card h5 {
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            color: #666;
            font-weight: 500;
        }
        .info-value {
            color: #333;
            font-weight: 600;
        }
        .btn-logout {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            width: 100%;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.html"><i class="fa-solid fa-laptop-code"></i> Portfolio Zuliansyah</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="edit_profile.php"><i class="fa-solid fa-user-edit"></i> Edit Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid" style="margin-top: 70px;">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="sidebar">
                    <h6 class="mb-3 text-muted" style="font-weight: 700;">MENU</h6>
                    <a href="user_dashboard.php" class="nav-link active">
                        <i class="fa-solid fa-home"></i> Dashboard
                    </a>
                    <a href="my_portfolio.php" class="nav-link">
                        <i class="fa-solid fa-briefcase"></i> Portfolio Saya
                    </a>
                    <a href="edit_profile.php" class="nav-link">
                        <i class="fa-solid fa-user-edit"></i> Edit Profil
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <div class="main-content">
                    <!-- User Card -->
                    <div class="user-card">
                        <div class="user-avatar">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <h4>Selamat datang, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h4>
                        <p style="margin-bottom: 0; opacity: 0.9;">Role: <strong>Regular User</strong></p>
                    </div>

                    <!-- Dashboard Info -->
                    <h5 class="mb-4" style="font-weight: 700;">Informasi Akun Anda</h5>

                    <div class="info-card">
                        <h5><i class="fa-solid fa-user-circle"></i> Data Pribadi</h5>
                        <div class="info-item">
                            <span class="info-label">Nama Lengkap</span>
                            <span class="info-value"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Username</span>
                            <span class="info-value">@<?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email</span>
                            <span class="info-value"><?php echo htmlspecialchars($_SESSION['email']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Tipe Akun</span>
                            <span class="info-value"><span class="badge bg-primary">User</span></span>
                        </div>
                    </div>

                    <div class="info-card">
                        <h5><i class="fa-solid fa-circle-info"></i> Akses Sebagai User</h5>
                        <p>Sebagai user regular, Anda dapat:</p>
                        <ul class="list-unstyled">
                            <li><i class="fa-solid fa-check" style="color: #28a745;"></i> Melihat portfolio dan project</li>
                            <li><i class="fa-solid fa-check" style="color: #28a745;"></i> Melihat detail project lengkap</li>
                            <li><i class="fa-solid fa-check" style="color: #28a745;"></i> Mengedit profil pribadi</li>
                            <li><i class="fa-solid fa-times" style="color: #dc3545;"></i> Tidak dapat mengakses panel admin</li>
                        </ul>
                    </div>

                    <a href="index.html" class="btn btn-outline-primary">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Portfolio
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
