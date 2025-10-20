<?php
require_once '../config/database.php';

if (!is_logged_in()) {
    redirect('../auth/login.php');
}

$user_id = $_SESSION['user_id'];

// Get habit ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('habits.php');
}

$habit_id = (int)$_GET['id'];

// Verify ownership and delete
$query = "DELETE FROM habits WHERE id_habit = $habit_id AND id_user = $user_id";

if ($conn->query($query)) {
    if ($conn->affected_rows > 0) {
        $_SESSION['success_message'] = 'Kebiasaan berhasil dihapus!';
    } else {
        $_SESSION['error_message'] = 'Kebiasaan tidak ditemukan!';
    }
} else {
    $_SESSION['error_message'] = 'Gagal menghapus kebiasaan!';
}

redirect('habits.php');
?>