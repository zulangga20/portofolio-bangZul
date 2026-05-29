<?php
require_once 'session_check.php';
require_once '../koneksi.php';
requireAdmin();

// Get semua users
$query = "SELECT * FROM users ORDER BY created_at DESC";
$result = mysqli_query($koneksi, $query);
$total_users = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Admin Panel</title>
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
        .main-content {
            padding: 30px;
        }
        .table-responsive {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 20px;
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
            margin-right: 5px;
        }
        .search-box {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="admin_dashboard.php"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
            <span class="navbar-text text-white">Kelola User</span>
        </div>
    </nav>

    <div class="container-fluid" style="margin-top: 70px;">
        <div class="main-content">
            <h4 class="mb-4"><i class="fa-solid fa-users"></i> Manajemen User</h4>

            <div class="search-box">
                <input type="text" class="form-control" id="searchInput" placeholder="Cari user berdasarkan nama, username, atau email...">
            </div>

            <div class="table-responsive">
                <table class="table table-hover" id="userTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Telepon</th>
                            <th>Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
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
                                <td><?php echo $row['phone'] ? htmlspecialchars($row['phone']) : '-'; ?></td>
                                <td><?php echo $created; ?></td>
                                <td>
                                    <a href="view_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info btn-action" title="Lihat">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning btn-action" title="Edit">
                                        <i class="fa-solid fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php if ($total_users === 0): ?>
                    <div class="alert alert-info m-0">
                        <i class="fa-solid fa-circle-info"></i> Belum ada user terdaftar
                    </div>
                <?php endif; ?>
            </div>

            <p class="text-muted mt-3">Total: <strong><?php echo $total_users; ?></strong> user terdaftar</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#userTable tbody tr');

            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchValue) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
