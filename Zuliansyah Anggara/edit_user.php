<?php
require_once 'session_check.php';
require_once '../koneksi.php';
requireAdmin();

// Get user data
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

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_role') {
        $new_role = $_POST['role'] ?? '';
        if (in_array($new_role, ['admin', 'user'])) {
            $update_query = "UPDATE users SET role = ? WHERE id = ?";
            $stmt = mysqli_prepare($koneksi, $update_query);
            mysqli_stmt_bind_param($stmt, "si", $new_role, $id);
            if (mysqli_stmt_execute($stmt)) {
                $success = "Role berhasil diubah menjadi $new_role";
                $user['role'] = $new_role;
            } else {
                $error = "Gagal mengubah role";
            }
        }
    } elseif ($action === 'delete') {
        $delete_query = "DELETE FROM users WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $delete_query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: admin_dashboard.php?success=User berhasil dihapus");
            exit;
        } else {
            $error = "Gagal menghapus user";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .card {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border: none;
            border-radius: 12px;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 12px 12px 0 0;
            font-weight: 600;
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
                <div class="card">
                    <div class="card-header">
                        <i class="fa-solid fa-user-edit"></i> Edit User
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fa-solid fa-check-circle"></i> <?php echo $success; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <h5 class="mb-4">Informasi User</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Nama Lengkap</label>
                                <p class="form-control-plaintext"><strong><?php echo htmlspecialchars($user['full_name']); ?></strong></p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Username</label>
                                <p class="form-control-plaintext"><strong>@<?php echo htmlspecialchars($user['username']); ?></strong></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Email</label>
                                <p class="form-control-plaintext"><strong><?php echo htmlspecialchars($user['email']); ?></strong></p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Terdaftar Pada</label>
                                <p class="form-control-plaintext"><strong><?php echo date('d M Y H:i', strtotime($user['created_at'])); ?></strong></p>
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-4">Ubah Role</h5>
                        <form method="POST">
                            <input type="hidden" name="action" value="update_role">
                            <div class="mb-3">
                                <label for="role" class="form-label">Pilih Role</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>User (Regular)</option>
                                    <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                </select>
                                <small class="text-muted">Role saat ini: <strong><?php echo ucfirst($user['role']); ?></strong></small>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-save"></i> Simpan Perubahan
                            </button>
                        </form>

                        <hr>

                        <h5 class="mb-3 text-danger">Zona Bahaya</h5>
                        <form method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.');">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="btn btn-danger">
                                <i class="fa-solid fa-trash"></i> Hapus User
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
