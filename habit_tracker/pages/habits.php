<?php
require_once '../config/database.php';

if (!is_logged_in()) {
    redirect('../auth/login.php');
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get all habits with today's status
$today = date('Y-m-d');
$query_habits = "SELECT h.*, 
                 COALESCE(p.status, 'belum') as today_status
                 FROM habits h
                 LEFT JOIN progress p ON h.id_habit = p.id_habit AND p.tanggal = '$today'
                 WHERE h.id_user = $user_id
                 ORDER BY h.tanggal_dibuat DESC";
$habits = $conn->query($query_habits);

// Get categories
$categories = ['Kesehatan', 'Belajar', 'Produktivitas', 'Olahraga', 'Keuangan', 'Sosial', 'Spiritual', 'Lainnya'];

// Get success/error messages
$success = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
$error = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebiasaan Saya - Habit Tracker</title>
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
        <div class="section-header" style="margin-top: 2rem;">
            <h2>📚 Semua Kebiasaan</h2>
            <a href="add_habit.php" class="btn btn-primary">+ Tambah Kebiasaan Baru</a>
        </div>

        <!-- Filter Buttons -->
        <div class="filter-buttons" style="margin-bottom: 2rem;">
            <button class="filter-btn active" data-category="semua" onclick="filterHabits('semua')">
                Semua
            </button>
            <?php foreach ($categories as $cat): ?>
                <button class="filter-btn" data-category="<?php echo $cat; ?>" onclick="filterHabits('<?php echo $cat; ?>')">
                    <?php echo $cat; ?>
                </button>
            <?php endforeach; ?>
        </div>

        <?php if ($habits && $habits->num_rows > 0): ?>
            <div class="habits-grid">
                <?php while ($habit = $habits->fetch_assoc()): ?>
                    <div class="habit-card" data-category="<?php echo htmlspecialchars($habit['kategori']); ?>">
                        <div class="habit-header">
                            <div>
                                <h3 class="habit-title"><?php echo htmlspecialchars($habit['nama_habit']); ?></h3>
                                <span class="habit-category"><?php echo htmlspecialchars($habit['kategori']); ?></span>
                                <p class="habit-description"><?php echo htmlspecialchars($habit['deskripsi']); ?></p>
                                <small style="color: var(--text-light); font-size: 0.8rem;">
                                    Dibuat: <?php echo format_tanggal($habit['tanggal_dibuat']); ?>
                                </small>
                            </div>
                        </div>
                        
                        <div class="habit-actions">
                            <div class="checkbox-wrapper">
                                <input type="checkbox" 
                                       class="habit-checkbox" 
                                       id="habit_<?php echo $habit['id_habit']; ?>"
                                       <?php echo $habit['today_status'] == 'selesai' ? 'checked' : ''; ?>
                                       onchange="toggleProgress(<?php echo $habit['id_habit']; ?>, this)">
                                <label for="habit_<?php echo $habit['id_habit']; ?>">Selesai hari ini</label>
                            </div>
                            <div class="action-buttons">
                                <a href="edit_habit.php?id=<?php echo $habit['id_habit']; ?>" 
                                   class="icon-btn" title="Edit">
                                    ✏️
                                </a>
                                <button onclick="confirmDelete(<?php echo $habit['id_habit']; ?>, '<?php echo htmlspecialchars($habit['nama_habit']); ?>')" 
                                        class="icon-btn danger" title="Hapus">
                                    🗑️
                                </button>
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