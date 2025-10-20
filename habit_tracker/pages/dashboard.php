<?php
require_once '../config/database.php';

if (!is_logged_in()) {
    redirect('../auth/login.php');
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get random quote
$quote = get_random_quote($conn);

// Get total habits
$query_total = "SELECT COUNT(*) as total FROM habits WHERE id_user = $user_id";
$result_total = $conn->query($query_total);
$total_habits = $result_total->fetch_assoc()['total'];

// Get today's completed habits
$today = date('Y-m-d');
$query_today = "SELECT COUNT(DISTINCT p.id_habit) as completed 
                FROM progress p 
                JOIN habits h ON p.id_habit = h.id_habit 
                WHERE h.id_user = $user_id AND p.tanggal = '$today' AND p.status = 'selesai'";
$result_today = $conn->query($query_today);
$today_complete = $result_today->fetch_assoc()['completed'];

// Calculate consistency (last 7 days)
$week_ago = date('Y-m-d', strtotime('-7 days'));
$query_consistency = "SELECT 
                        COUNT(DISTINCT DATE(p.tanggal)) as days_tracked,
                        COUNT(DISTINCT CASE WHEN p.status = 'selesai' THEN p.id_habit END) as completed_count
                      FROM progress p
                      JOIN habits h ON p.id_habit = h.id_habit
                      WHERE h.id_user = $user_id AND p.tanggal BETWEEN '$week_ago' AND '$today'";
$result_cons = $conn->query($query_consistency);
$cons_data = $result_cons->fetch_assoc();
$total_possible = $total_habits * 7;
$consistency = $total_possible > 0 ? round(($cons_data['completed_count'] / $total_possible) * 100) : 0;

// Get habits with today's status
$query_habits = "SELECT h.*, 
                 COALESCE(p.status, 'belum') as today_status
                 FROM habits h
                 LEFT JOIN progress p ON h.id_habit = p.id_habit AND p.tanggal = '$today'
                 WHERE h.id_user = $user_id
                 ORDER BY h.tanggal_dibuat DESC
                 LIMIT 6";
$habits = $conn->query($query_habits);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Habit Tracker</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-content">
            <a href="dashboard.php" class="logo">
                <span>🌱</span> Habit Tracker
            </a>
            <ul class="nav-links">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="habits.php">Kebiasaan Saya</a></li>
                <li><a href="add_habit.php">+ Tambah</a></li>
                <li><a href="../auth/logout.php">Keluar</a></li>
                <li><button id="themeToggle" class="theme-toggle">🌙</button></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <h1>Halo, <?php echo htmlspecialchars($username); ?>! 👋</h1>
            <p>Semangat untuk hari ini! Konsistensi adalah kunci kesuksesan.</p>
        </div>

        <!-- Quote of the Day -->
        <div class="quote-card">
            <div class="quote-icon">"</div>
            <blockquote><?php echo htmlspecialchars($quote['teks_quote']); ?></blockquote>
            <cite>— <?php echo htmlspecialchars($quote['sumber']); ?></cite>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <h3 id="totalHabits"><?php echo $total_habits; ?></h3>
                <p>Total Kebiasaan</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <h3 id="todayComplete"><?php echo $today_complete; ?></h3>
                <p>Selesai Hari Ini</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🔥</div>
                <h3 id="consistency"><?php echo $consistency; ?>%</h3>
                <p>Tingkat Konsistensi</p>
            </div>
        </div>

        <!-- Recent Habits -->
        <div class="section-header">
            <h2>Kebiasaan Hari Ini</h2>
            <a href="habits.php" class="btn btn-secondary">Lihat Semua</a>
        </div>

        <?php if ($habits && $habits->num_rows > 0): ?>
            <div class="habits-grid">
                <?php while ($habit = $habits->fetch_assoc()): ?>
                    <div class="habit-card" data-category="<?php echo htmlspecialchars($habit['kategori']); ?>">
                        <div class="habit-header">
                            <div>
                                <h3 class="habit-title"><?php echo htmlspecialchars($habit['nama_habit']); ?></h3>
                                <span class="habit-category"><?php echo htmlspecialchars($habit['kategori']); ?></span>
                            </div>
                        </div>
                        <p class="habit-description"><?php echo htmlspecialchars($habit['deskripsi']); ?></p>
                        <div class="habit-actions">
                            <div class="checkbox-wrapper">
                                <input type="checkbox" 
                                       class="habit-checkbox" 
                                       id="habit_<?php echo $habit['id_habit']; ?>"
                                       <?php echo $habit['today_status'] == 'selesai' ? 'checked' : ''; ?>
                                       onchange="toggleProgress(<?php echo $habit['id_habit']; ?>, this)">
                                <label for="habit_<?php echo $habit['id_habit']; ?>">Selesai hari ini</label>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="emoji">🎯</div>
                <h3>Belum Ada Kebiasaan</h3>
                <p>Mulai dengan menambahkan kebiasaan pertamamu!</p>
                <a href="add_habit.php" class="btn btn-primary" style="margin-top: 1rem;">Tambah Kebiasaan</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>