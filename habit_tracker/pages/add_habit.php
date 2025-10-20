<?php
require_once '../config/database.php';

if (!is_logged_in()) {
    redirect('../auth/login.php');
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_habit = clean_input($_POST['nama_habit']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $kategori = clean_input($_POST['kategori']);
    
    if (empty($nama_habit) || empty($kategori)) {
        $error = 'Nama kebiasaan dan kategori harus diisi!';
    } else {
        $query = "INSERT INTO habits (id_user, nama_habit, deskripsi, kategori, tanggal_dibuat) 
                  VALUES ($user_id, '$nama_habit', '$deskripsi', '$kategori', NOW())";
        
        if ($conn->query($query)) {
            $_SESSION['success_message'] = 'Kebiasaan berhasil ditambahkan!';
            redirect('habits.php');
        } else {
            $error = 'Gagal menambahkan kebiasaan!';
        }
    }
}

$categories = ['Kesehatan', 'Belajar', 'Produktivitas', 'Olahraga', 'Keuangan', 'Sosial', 'Spiritual', 'Lainnya'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kebiasaan - Habit Tracker</title>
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
        <div class="form-card">
            <h2>➕ Tambah Kebiasaan Baru</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" id="addHabitForm">
                <div class="form-group">
                    <label for="nama_habit">Nama Kebiasaan *</label>
                    <input type="text" id="nama_habit" name="nama_habit" class="form-control" 
                           placeholder="Contoh: Baca buku 30 menit" required
                           value="<?php echo isset($_POST['nama_habit']) ? htmlspecialchars($_POST['nama_habit']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="kategori">Kategori *</label>
                    <select id="kategori" name="kategori" class="form-control" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat; ?>" 
                                    <?php echo (isset($_POST['kategori']) && $_POST['kategori'] == $cat) ? 'selected' : ''; ?>>
                                <?php echo $cat; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" 
                              placeholder="Jelaskan kebiasaan ini (opsional)" rows="4"><?php echo isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : ''; ?></textarea>
                </div>
                
                <div class="form-actions">
                    <a href="habits.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Kebiasaan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>