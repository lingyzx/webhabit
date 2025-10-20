<?php
if (!isset($_SESSION)) {
    session_start();
}

// Cek apakah user sudah login untuk halaman yang memerlukan autentikasi
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Habit Tracker</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <meta name="description" content="Aplikasi tracking kebiasaan harian dengan motivasi">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌱</text></svg>">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-content">
            <a href="<?php echo isset($_SESSION['user_id']) ? '../pages/dashboard.php' : '../auth/login.php'; ?>" class="logo">
                <span>🌱</span> Habit Tracker
            </a>
            <?php if (isset($_SESSION['user_id'])): ?>
            <ul class="nav-links">
                <li><a href="../pages/dashboard.php">Dashboard</a></li>
                <li><a href="../pages/habits.php">Kebiasaan Saya</a></li>
                <li><a href="../pages/progress.php">Progress</a></li>
                <li><a href="../pages/add_habit.php">+ Tambah</a></li>
                <li><a href="../auth/logout.php">Keluar</a></li>
                <li><button id="themeToggle" class="theme-toggle">🌙</button></li>
            </ul>
            <?php endif; ?>
        </div>
    </nav>