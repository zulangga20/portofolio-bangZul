<?php
require_once '../koneksi.php';

// Ensure the guestbook table exists.
$createTableSql = "CREATE TABLE IF NOT EXISTS guestbook_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) DEFAULT NULL,
    message TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
mysqli_query($koneksi, $createTableSql);

// Check if it's an AJAX request
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle both form and AJAX JSON requests
    if ($isAjax && $_SERVER['CONTENT_TYPE'] === 'application/json') {
        $input = json_decode(file_get_contents('php://input'), true);
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        $message = trim($input['message'] ?? '');
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $message = trim($_POST['message'] ?? '');
    }

    if ($name === '' || $message === '') {
        $error = 'Nama dan pesan wajib diisi.';
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO guestbook_entries (name, email, message) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $message);
        if (mysqli_stmt_execute($stmt)) {
            // If AJAX request, return JSON
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true]);
                exit;
            }
            $success = 'Terima kasih! Pesan Anda sudah dikirim.';
            $name = $email = $message = '';
        } else {
            $error = 'Gagal menyimpan pesan. Silakan coba lagi.';
            // If AJAX request, return JSON error
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'error' => $error]);
                exit;
            }
        }
        mysqli_stmt_close($stmt);
    }
    
    // If AJAX and validation error, return JSON
    if ($isAjax && $error) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => $error]);
        exit;
    }
}

$entries = [];
$result = mysqli_query($koneksi, "SELECT name, email, message, created_at FROM guestbook_entries ORDER BY created_at DESC LIMIT 50");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $entries[] = $row;
    }
    mysqli_free_result($result);
}
$entryCount = count($entries);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Guestbook - Portfolio Zuliansyah Anggara</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/style.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
      integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg fixed-top">
      <div class="container">
        <a href="index.html" class="navbar-brand"><i class="fa-solid fa-laptop-code fa-2x"></i>&nbsp;Zuliansyah Anggara</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse text-right" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="index.html#portofolio">Portofolio</a></li>
            <li class="nav-item"><a class="nav-link" href="index.html#skills">Skills</a></li>
            <li class="nav-item"><a class="nav-link" href="index.html#about">Tentang Saya</a></li>
            <li class="nav-item"><a class="nav-link" href="index.html#services">Layanan</a></li>
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="guestbook.php">Guestbook</a></li>
            <li class="nav-item"><a class="nav-link" href="index.html#contact">Contact</a></li>
          </ul>
          <ul class="navbar-nav navbar-right">
            <li class="nav-item"><a class="nav-link" href="login.php" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff !important; border-radius: 5px; padding: 8px 15px !important; margin-left: 10px;"><i class="fa-solid fa-right-to-bracket"></i> Login</a></li>
            <li class="nav-item"><a class="nav-link" href="register.php"><i class="fa-solid fa-user-plus"></i> Register</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container-fluid guestbook-hero py-5" style="margin-top: 90px;">
      <div class="container">
        <div class="row align-items-center gy-4">
          <div class="col-lg-7 text-white">
            <h1 class="display-4 fw-bold">Buku Tamu</h1>
            <p class="lead mb-4">Tinggalkan komentar, saran, atau dukungan Anda untuk portfolio saya.</p>
            <p class="text-white-75">Pesan Anda akan muncul langsung di halaman ini setelah disimpan. Saya menghargai setiap masukan agar terus berkembang.</p>
            <div class="d-flex flex-wrap gap-3 mt-4">
              <a href="guestbook.php#write-message" class="btn btn-light btn-lg">Tulis Pesan</a>
              <a href="index.html" class="btn btn-outline-light btn-lg">Kembali ke Home</a>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="guestbook-stats p-4 rounded-4 shadow-lg bg-white">
              <h5 class="mb-3">Statistik Buku Tamu</h5>
              <p class="mb-2 text-muted">Total pesan terkini</p>
              <h2 class="fw-bold"><?php echo $entryCount; ?></h2>
              <p class="mb-0">Pesan akan tampil secara real-time di bagian komentar.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="container py-5">      <div class="row gy-4">
        <div class="col-lg-5" id="write-message">
          <div class="card shadow-sm guestbook-card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                  <h4 class="card-title mb-1">Tulis Pesan</h4>
                  <p class="text-muted mb-0">Bagikan pesan singkat Anda dengan saya.</p>
                </div>
                <span class="badge bg-primary py-2 px-3"><?php echo $entryCount; ?> Pesan</span>
              </div>
              <?php if ($success): ?>
                <div class="alert alert-success" role="alert"><?php echo htmlspecialchars($success); ?></div>
              <?php endif; ?>
              <?php if ($error): ?>
                <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
              <?php endif; ?>
              <form action="guestbook.php" method="post">
                <div class="mb-3">
                  <label for="name" class="form-label">Nama</label>
                  <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                </div>
                <div class="mb-3">
                  <label for="email" class="form-label">Email (opsional)</label>
                  <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>">
                </div>
                <div class="mb-3">
                  <label for="message" class="form-label">Pesan</label>
                  <textarea class="form-control" id="message" name="message" rows="6" required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">Kirim Pesan</button>
              </form>
            </div>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="card shadow-sm guestbook-card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                  <h4 class="card-title mb-1">Komentar Terbaru</h4>
                  <p class="text-muted mb-0">Lihat pesan terbaru dari pengunjung portfolio.</p>
                </div>
                <span class="badge bg-secondary py-2 px-3"><?php echo $entryCount; ?> Entri</span>
              </div>
              <?php if (empty($entries)): ?>
                <div class="text-center py-5">
                  <p class="text-muted mb-2">Belum ada pesan di guestbook.</p>
                  <a href="#write-message" class="btn btn-outline-primary">Jadilah yang pertama</a>
                </div>
              <?php else: ?>
                <?php foreach ($entries as $entry): ?>
                  <div class="mb-4 p-4 rounded-4 border guestbook-entry">
                    <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-3">
                      <div>
                        <h5 class="mb-1"><?php echo htmlspecialchars($entry['name']); ?></h5>
                        <?php if ($entry['email']): ?>
                          <p class="mb-0 text-muted"><a href="mailto:<?php echo htmlspecialchars($entry['email']); ?>"><?php echo htmlspecialchars($entry['email']); ?></a></p>
                        <?php endif; ?>
                      </div>
                      <small class="text-muted"><?php echo date('d M Y H:i', strtotime($entry['created_at'])); ?></small>
                    </div>
                    <p class="mb-0 text-secondary guestbook-message"><?php echo nl2br(htmlspecialchars($entry['message'])); ?></p>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
