<?php
require_once 'session_check.php';
require_once '../koneksi.php';
requireAdmin();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: admin_dashboard.php");
    exit;
}

$query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header("Location: admin_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat User - Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .profile-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }
        .info-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-left: 4px solid #667eea;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        .info-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="admin_dashboard.php"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <!-- Profile Card -->
                <div class="profile-card">
                    <div class="profile-avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($user['full_name']); ?></h3>
                    <p style="opacity: 0.9;">@<?php echo htmlspecialchars($user['username']); ?></p>
                    <span class="badge bg-light text-dark" style="font-size: 1rem;">
                        <?php echo ucfirst($user['role']); ?>
                    </span>
                </div>

                <!-- Info Card -->
                <div class="info-card">
                    <h5 class="mb-4"><i class="fa-solid fa-user-circle"></i> Data Akun</h5>
                    <div class="info-item">
                        <span class="text-muted">Nama Lengkap</span>
                        <strong><?php echo htmlspecialchars($user['full_name']); ?></strong>
                    </div>
                    <div class="info-item">
                        <span class="text-muted">Username</span>
                        <strong>@<?php echo htmlspecialchars($user['username']); ?></strong>
                    </div>
                    <div class="info-item">
                        <span class="text-muted">Email</span>
                        <strong><?php echo htmlspecialchars($user['email']); ?></strong>
                    </div>
                    <div class="info-item">
                        <span class="text-muted">Role</span>
                        <strong><span class="badge <?php echo $user['role'] === 'admin' ? 'bg-danger' : 'bg-primary'; ?>"><?php echo ucfirst($user['role']); ?></span></strong>
                    </div>
                    <div class="info-item">
                        <span class="text-muted">Telepon</span>
                        <strong><?php echo $user['phone'] ? htmlspecialchars($user['phone']) : '-'; ?></strong>
                    </div>
                    <div class="info-item">
                        <span class="text-muted">Alamat</span>
                        <strong><?php echo $user['address'] ? htmlspecialchars($user['address']) : '-'; ?></strong>
                    </div>
                    <div class="info-item">
                        <span class="text-muted">Terdaftar Pada</span>
                        <strong><?php echo date('d M Y H:i', strtotime($user['created_at'])); ?></strong>
                    </div>
                    <div class="info-item">
                        <span class="text-muted">Terakhir Update</span>
                        <strong><?php echo date('d M Y H:i', strtotime($user['updated_at'])); ?></strong>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mb-3">
                    <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-warning">
                        <i class="fa-solid fa-edit"></i> Edit User
                    </a>
                    <a href="admin_dashboard.php" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
