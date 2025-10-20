<?php
require_once '../config/database.php';

if (!is_logged_in()) {
    redirect('../auth/login.php');
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get date range (last 30 days)
$end_date = date('Y-m-d');
$start_date = date('Y-m-d', strtotime('-30 days'));

// Get all user habits
$query_habits = "SELECT id_habit, nama_habit, kategori FROM habits WHERE id_user = $user_id ORDER BY nama_habit";
$habits = $conn->query($query_habits);

// Get progress data for calendar view
$query_progress = "SELECT h.id_habit, h.nama_habit, p.tanggal, p.status, h.kategori
                   FROM habits h
                   LEFT JOIN progress p ON h.id_habit = p.id_habit 
                       AND p.tanggal BETWEEN '$start_date' AND '$end_date'
                   WHERE h.id_user = $user_id
                   ORDER BY h.nama_habit, p.tanggal DESC";
$progress_data = $conn->query($query_progress);

// Organize data by habit
$habits_progress = [];
while ($row = $progress_data->fetch_assoc()) {
    $habit_id = $row['id_habit'];
    if (!isset($habits_progress[$habit_id])) {
        $habits_progress[$habit_id] = [
            'nama' => $row['nama_habit'],
            'kategori' => $row['kategori'],
            'dates' => []
        ];
    }
    if ($row['tanggal']) {
        $habits_progress[$habit_id]['dates'][$row['tanggal']] = $row['status'];
    }
}

// Calculate statistics per habit
$stats_per_habit = [];
foreach ($habits_progress as $habit_id => $data) {
    $total_days = 30;
    $completed = count(array_filter($data['dates'], function($status) { return $status == 'selesai'; }));
    $percentage = round(($completed / $total_days) * 100);
    $stats_per_habit[$habit_id] = [
        'completed' => $completed,
        'percentage' => $percentage,
        'total' => $total_days
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress - Habit Tracker</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .progress-container {
            background: var(--bg-card);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 5px 20px var(--shadow);
            margin-bottom: 2rem;
        }
        
        .habit-progress-item {
            margin-bottom: 2.5rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--border);
        }
        
        .habit-progress-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .habit-progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .habit-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-main);
        }
        
        .habit-stats {
            text-align: right;
            color: var(--text-light);
        }
        
        .habit-stats strong {
            color: var(--primary);
            font-size: 1.3rem;
        }
        
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(30px, 1fr));
            gap: 8px;
            margin-top: 1rem;
        }
        
        .calendar-day {
            aspect-ratio: 1;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }
        
        .calendar-day.empty {
            background: var(--bg-main);
            border: 1px dashed var(--border);
        }
        
        .calendar-day.completed {
            background: var(--success);
            color: white;
            font-weight: 600;
        }
        
        .calendar-day.pending {
            background: var(--bg-main);
            border: 2px solid var(--border);
        }
        
        .calendar-day:hover {
            transform: scale(1.1);
            box-shadow: 0 2px 8px var(--shadow);
        }
        
        .calendar-day-label {
            font-size: 0.65rem;
            color: var(--text-light);
        }
        
        .legend {
            display: flex;
            gap: 2rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--text-light);
        }
        
        .legend-box {
            width: 20px;
            height: 20px;
            border-radius: 4px;
        }
        
        .overall-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .overall-stat-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 16px;
            text-align: center;
        }
        
        .overall-stat-card h3 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        
        .overall-stat-card p {
            opacity: 0.9;
            font-size: 0.95rem;
        }
    </style>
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
                <li><a href="progress.php">Progress</a></li>
                <li><a href="add_habit.php">+ Tambah</a></li>
                <li><a href="../auth/logout.php">Keluar</a></li>
                <li><button id="themeToggle" class="theme-toggle">🌙</button></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="section-header" style="margin-top: 2rem;">
            <h2>📊 Progress Kebiasaan</h2>
            <p style="color: var(--text-light);">Visualisasi 30 hari terakhir</p>
        </div>

        <?php if (count($habits_progress) > 0): ?>
            <!-- Overall Statistics -->
            <div class="overall-stats">
                <?php
                $total_completed = array_sum(array_column($stats_per_habit, 'completed'));
                $total_possible = count($habits_progress) * 30;
                $overall_percentage = $total_possible > 0 ? round(($total_completed / $total_possible) * 100) : 0;
                ?>
                <div class="overall-stat-card">
                    <h3><?php echo count($habits_progress); ?></h3>
                    <p>Total Kebiasaan Aktif</p>
                </div>
                <div class="overall-stat-card">
                    <h3><?php echo $total_completed; ?></h3>
                    <p>Total Hari Diselesaikan</p>
                </div>
                <div class="overall-stat-card">
                    <h3><?php echo $overall_percentage; ?>%</h3>
                    <p>Rata-rata Konsistensi</p>
                </div>
            </div>

            <!-- Progress per Habit -->
            <div class="progress-container">
                <?php foreach ($habits_progress as $habit_id => $habit_data): ?>
                    <div class="habit-progress-item">
                        <div class="habit-progress-header">
                            <div>
                                <div class="habit-name"><?php echo htmlspecialchars($habit_data['nama']); ?></div>
                                <span class="habit-category"><?php echo htmlspecialchars($habit_data['kategori']); ?></span>
                            </div>
                            <div class="habit-stats">
                                <strong><?php echo $stats_per_habit[$habit_id]['percentage']; ?>%</strong>
                                <br>
                                <small><?php echo $stats_per_habit[$habit_id]['completed']; ?>/<?php echo $stats_per_habit[$habit_id]['total']; ?> hari</small>
                            </div>
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $stats_per_habit[$habit_id]['percentage']; ?>%"></div>
                        </div>
                        
                        <!-- Calendar Grid -->
                        <div class="calendar-grid">
                            <?php
                            for ($i = 29; $i >= 0; $i--) {
                                $date = date('Y-m-d', strtotime("-$i days"));
                                $day = date('d', strtotime($date));
                                $status = isset($habit_data['dates'][$date]) ? $habit_data['dates'][$date] : 'pending';
                                $class = $status == 'selesai' ? 'completed' : ($status == 'belum' ? 'pending' : 'empty');
                                echo "<div class='calendar-day $class' title='$date'>";
                                echo "<span class='calendar-day-label'>$day</span>";
                                echo "</div>";
                            }
                            ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <!-- Legend -->
                <div class="legend">
                    <div class="legend-item">
                        <div class="legend-box" style="background: var(--success);"></div>
                        <span>Selesai</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-box" style="background: var(--bg-main); border: 2px solid var(--border);"></div>
                        <span>Belum Selesai</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-box" style="background: var(--bg-main); border: 1px dashed var(--border);"></div>
                        <span>Tidak Ada Data</span>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="emoji">📊</div>
                <h3>Belum Ada Data Progress</h3>
                <p>Tambahkan kebiasaan dan mulai tracking untuk melihat progress!</p>
                <a href="add_habit.php" class="btn btn-primary" style="margin-top: 1rem;">Tambah Kebiasaan</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>