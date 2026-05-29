<?php
require_once 'session_check.php';
require_once '../koneksi.php';
requireAdmin();

// Get statistik
$total_users = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as count FROM users WHERE role='user'"))['count'];
$total_admins = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as count FROM users WHERE role='admin'"))['count'];
$total_all = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as count FROM users"))['count'];

// Get daftar users
$query_users = "SELECT * FROM users ORDER BY created_at DESC";
$result_users = mysqli_query($koneksi, $query_users);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portfolio Zuliansyah Anggara</title>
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
        .admin-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .admin-avatar {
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
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            text-align: center;
            border-top: 4px solid #667eea;
        }
        .stat-card i {
            font-size: 2rem;
            color: #667eea;
            margin-bottom: 10px;
        }
        .stat-card h4 {
            color: #333;
            font-weight: 700;
            margin: 10px 0;
        }
        .stat-card p {
            color: #666;
            margin-bottom: 0;
        }
        .table-responsive {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 20px;
        }
        .table {
            margin-bottom: 0;
        }
        .table th {
            background: #f8f9fa;
            border-top: none;
            font-weight: 600;
            color: #666;
        }
        .badge-user {
            background: #007bff;
        }
        .badge-admin {
            background: #dc3545;
        }
        .btn-action {
            padding: 5px 10px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.html"><i class="fa-solid fa-laptop-code"></i> Admin Panel</a>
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
                            <li><a class="dropdown-item" href="admin_edit_profile.php"><i class="fa-solid fa-user-edit"></i> Edit Profil</a></li>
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
                    <h6 class="mb-3 text-muted" style="font-weight: 700;">MENU ADMIN</h6>
                    <a href="admin_dashboard.php" class="nav-link active">
                        <i class="fa-solid fa-chart-line"></i> Dashboard
                    </a>
                    <a href="manage_users.php" class="nav-link">
                        <i class="fa-solid fa-users"></i> Kelola User
                    </a>
                    <a href="admin_edit_profile.php" class="nav-link">
                        <i class="fa-solid fa-user-edit"></i> Edit Profil
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <div class="main-content">
                    <!-- Admin Card -->
                    <div class="admin-card">
                        <div class="admin-avatar">
                            <i class="fa-solid fa-shield"></i>
                        </div>
                        <h4>Selamat datang, Admin <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h4>
                        <p style="margin-bottom: 0; opacity: 0.9;">Kelola sistem portfolio Anda</p>
                    </div>

                    <!-- Statistik -->
                    <h5 class="mb-4" style="font-weight: 700;"><i class="fa-solid fa-chart-pie"></i> Statistik</h5>

                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="stat-card">
                                <i class="fa-solid fa-users"></i>
                                <h4><?php echo $total_all; ?></h4>
                                <p>Total User</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <i class="fa-solid fa-user"></i>
                                <h4><?php echo $total_users; ?></h4>
                                <p>Regular User</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <i class="fa-solid fa-user-shield"></i>
                                <h4><?php echo $total_admins; ?></h4>
                                <p>Admin</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stat-card">
                                <i class="fa-solid fa-calendar-days"></i>
                                <h4><?php echo date('Y'); ?></h4>
                                <p>Tahun</p>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar User -->
                    <h5 class="mb-3" style="font-weight: 700;"><i class="fa-solid fa-list"></i> Daftar User Terdaftar</h5>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Terdaftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result_users)) {
                                    $badge_class = $row['role'] === 'admin' ? 'badge-admin' : 'badge-user';
                                    $role_text = $row['role'] === 'admin' ? 'Admin' : 'User';
                                    $created = date('d M Y', strtotime($row['created_at']));
                                ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                                        <td>@<?php echo htmlspecialchars($row['username']); ?></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td><span class="badge <?php echo $badge_class; ?>"><?php echo $role_text; ?></span></td>
                                        <td><?php echo $created; ?></td>
                                        <td>
                                            <a href="view_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info btn-action">
                                                <i class="fa-solid fa-eye"></i> Lihat
                                            </a>
                                            <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning btn-action">
                                                <i class="fa-solid fa-edit"></i> Edit
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <a href="index.html" class="btn btn-outline-primary mt-3">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Portfolio
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
