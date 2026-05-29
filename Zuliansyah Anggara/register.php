<?php
require_once 'session_check.php';

// Jika sudah login, redirect ke dashboard
if (isLoggedIn()) {
    if (isAdmin()) {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Zuliansyah Anggara Portfolio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .register-container {
            max-width: 500px;
            width: 100%;
        }
        .register-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
        }
        .register-card .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .register-card .logo i {
            font-size: 3rem;
            color: #667eea;
        }
        .register-card h3 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .register-card .subtitle {
            text-align: center;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-control {
            border-radius: 8px;
            border: 2px solid #eee;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 20px;
            font-weight: 600;
            border-radius: 8px;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        .register-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .register-footer p {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0;
        }
        .register-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .register-footer a:hover {
            color: #764ba2;
        }
        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
        }
        .back-link a {
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        .back-link a:hover {
            gap: 12px;
        }
        .password-strength {
            margin-top: 8px;
            font-size: 0.85rem;
        }
        .strength-bar {
            height: 4px;
            background: #eee;
            border-radius: 2px;
            overflow: hidden;
            margin-top: 5px;
        }
        .strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
        }
    </style>
</head>
<body>
    <div class="back-link">
        <a href="index.html"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="register-container">
        <div class="register-card">
            <div class="logo">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h3>Buat Akun Baru</h3>
            <p class="subtitle">Daftar untuk mengakses portfolio saya</p>

            <form method="POST" action="process_register.php" id="registerForm">
                <div class="form-group">
                    <label for="full_name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="full_name" name="full_name" required placeholder="Masukkan nama lengkap">
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="Masukkan email">
                </div>

                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required placeholder="Masukkan username (minimal 3 karakter)">
                    <small class="text-muted">Username hanya boleh berisi huruf, angka, dan underscore</small>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required placeholder="Masukkan password (minimal 6 karakter)" onkeyup="checkPasswordStrength()">
                    <div class="password-strength">
                        Kekuatan: <span id="strengthText">Lemah</span>
                        <div class="strength-bar">
                            <div class="strength-fill" id="strengthBar"></div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required placeholder="Konfirmasi password">
                </div>

                <button type="submit" class="btn btn-register text-white">
                    <i class="fa-solid fa-user-check"></i> Daftar
                </button>
            </form>

            <div class="register-footer">
                <p>Sudah punya akun? <a href="login.php">Login sekarang</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthText = document.getElementById('strengthText');
            const strengthBar = document.getElementById('strengthBar');
            let strength = 0;
            let color = '#dc3545';
            let text = 'Lemah';

            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;

            if (strength <= 1) {
                color = '#dc3545';
                text = 'Lemah';
                strengthBar.style.width = '20%';
            } else if (strength <= 2) {
                color = '#ffc107';
                text = 'Sedang';
                strengthBar.style.width = '40%';
            } else if (strength <= 3) {
                color = '#28a745';
                text = 'Kuat';
                strengthBar.style.width = '60%';
            } else {
                color = '#17a2b8';
                text = 'Sangat Kuat';
                strengthBar.style.width = '100%';
            }

            strengthText.textContent = text;
            strengthBar.style.backgroundColor = color;
        }

        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirm_password = document.getElementById('confirm_password').value;
            const username = document.getElementById('username').value;

            if (password !== confirm_password) {
                e.preventDefault();
                alert('Password tidak cocok!');
                return false;
            }

            if (username.length < 3) {
                e.preventDefault();
                alert('Username minimal 3 karakter!');
                return false;
            }

            if (password.length < 6) {
                e.preventDefault();
                alert('Password minimal 6 karakter!');
                return false;
            }
        });
    </script>
</body>
</html>
