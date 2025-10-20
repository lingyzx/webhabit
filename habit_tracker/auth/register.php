<?php
require_once '../config/database.php';

// Redirect jika sudah login
if (is_logged_in()) {
    redirect('../pages/dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = clean_input($_POST['username']);
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Semua field harus diisi!';
    } elseif (strlen($username) < 3) {
        $error = 'Username minimal 3 karakter!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif ($password !== $confirm_password) {
        $error = 'Konfirmasi password tidak cocok!';
    } else {
        // Cek username sudah ada
        $check_username = $conn->prepare("SELECT id_user FROM users WHERE username = ?");
        $check_username->bind_param("s", $username);
        $check_username->execute();
        $result_username = $check_username->get_result();
        
        if ($result_username && $result_username->num_rows > 0) {
            $error = 'Username sudah digunakan!';
        } else {
            // Cek email sudah ada
            $check_email = $conn->prepare("SELECT id_user FROM users WHERE email = ?");
            $check_email->bind_param("s", $email);
            $check_email->execute();
            $result_email = $check_email->get_result();
            
            if ($result_email && $result_email->num_rows > 0) {
                $error = 'Email sudah terdaftar!';
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert user
                $insert_query = $conn->prepare("INSERT INTO users (username, email, password, tanggal_daftar) VALUES (?, ?, ?, NOW())");
                $insert_query->bind_param("sss", $username, $email, $hashed_password);
                
                if ($insert_query->execute()) {
                    $success = 'Registrasi berhasil! Silakan login.';
                    // Auto redirect setelah 2 detik
                    header("refresh:2;url=login.php");
                } else {
                    $error = 'Terjadi kesalahan saat registrasi!';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Habit Tracker</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h2>🌱 Mulai Perjalananmu!</h2>
            <p>Buat akun dan mulai kebiasaan baik hari ini</p>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" onsubmit="return validateForm('registerForm')" id="registerForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" 
                           placeholder="Pilih username unik" required minlength="3"
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" 
                           placeholder="email@example.com" required
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div style="position: relative;">
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="Minimal 6 karakter" required minlength="6"
                               style="padding-right: 45px;">
                        <button type="button" 
                                id="togglePassword" 
                                style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); 
                                       background: none; border: none; cursor: pointer; font-size: 1.2rem;"
                                title="Tampilkan Password">
                            👁️‍🗨️
                        </button>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password</label>
                    <div style="position: relative;">
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                               placeholder="Ulangi password" required minlength="6"
                               style="padding-right: 45px;">
                        <button type="button" 
                                id="toggleConfirmPassword" 
                                style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); 
                                       background: none; border: none; cursor: pointer; font-size: 1.2rem;"
                                title="Tampilkan Password">
                            👁️
                        </button>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
            </form>
            
            <div class="auth-footer">
                Sudah punya akun? <a href="login.php">Masuk di sini</a>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle Password Visibility
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            
            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function () {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    this.textContent = type === 'password' ? '👁️‍🗨️' : '👁️';
                    this.title = type === 'password' ? 'Tampilkan Password' : 'Sembunyikan Password';
                });
            }

            // Toggle Confirm Password Visibility
            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const confirmPasswordInput = document.getElementById('confirm_password');
            
            if (toggleConfirmPassword && confirmPasswordInput) {
                toggleConfirmPassword.addEventListener('click', function () {
                    const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    confirmPasswordInput.setAttribute('type', type);
                    this.textContent = type === 'password' ? '👁️‍🗨️' : '👁️';
                    this.title = type === 'password' ? 'Tampilkan Password' : 'Sembunyikan Password';
                });
            }

            // Form Validation
            window.validateForm = function (formId) {
                const form = document.getElementById(formId);
                if (!form) return false;

                const username = form.querySelector('#username').value.trim();
                const email = form.querySelector('#email').value.trim();
                const password = form.querySelector('#password').value;
                const confirmPassword = form.querySelector('#confirm_password').value;

                let error = '';

                if (!username || !email || !password || !confirmPassword) {
                    error = 'Semua field harus diisi!';
                } else if (username.length < 3) {
                    error = 'Username minimal 3 karakter!';
                } else if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email)) {
                    error = 'Format email tidak valid!';
                } else if (password.length < 6) {
                    error = 'Password minimal 6 karakter!';
                } else if (password !== confirmPassword) {
                    error = 'Konfirmasi password tidak cocok!';
                }

                if (error) {
                    alert(error);
                    return false;
                }
                return true;
            };
        });
    </script>
</body>
</html>