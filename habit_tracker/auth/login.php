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
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } else {
        $query = "SELECT id_user, username, email, password FROM users WHERE username = '$username' OR email = '$username'";
        $result = $conn->query($query);
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                
                redirect('../pages/dashboard.php');
            } else {
                $error = 'Password salah!';
            }
        } else {
            $error = 'Username atau email tidak ditemukan!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Habit Tracker</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h2>🌱 Selamat Datang Kembali!</h2>
            <p>Masuk untuk melanjutkan perjalanan kebiasaan baik kamu</p>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" onsubmit="return validateForm('loginForm')" id="loginForm">
                <div class="form-group">
                    <label for="username">Username atau Email</label>
                    <input type="text" id="username" name="username" class="form-control" 
                           placeholder="Masukkan username atau email" required
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div style="position: relative;">
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="Masukkan password" required
                               style="padding-right: 45px;">
                        <button type="button" 
                                id="togglePassword" 
                                style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); 
                                       background: none; border: none; cursor: pointer; font-size: 1.2rem;"
                                title="Tampilkan/Sembunyikan Password">
                            👁️‍🗨️
                        </button>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Masuk</button>
            </form>
            
            <div class="auth-footer">
                Belum punya akun? <a href="register.php">Daftar sekarang</a>
            </div>
        </div>
    </div>
    
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const isPasswordVisible = passwordInput.type === 'text';
            
            // Toggle input type
            passwordInput.type = isPasswordVisible ? 'password' : 'text';
            
            // Update eye icon
            this.textContent = isPasswordVisible ? '👁️‍🗨️' : '👁️';
            this.title = isPasswordVisible ? 'Tampilkan Password' : 'Sembunyikan Password';
        });
    </script>
</body>
</html>