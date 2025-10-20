<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// Get total habits
$query_total = "SELECT COUNT(*) as total FROM habits WHERE id_user = $user_id";
$result_total = $conn->query($query_total);
$total_habits = $result_total->fetch_assoc()['total'];

// Get today's completed habits
$query_today = "SELECT COUNT(DISTINCT p.id_habit) as completed 
                FROM progress p 
                JOIN habits h ON p.id_habit = h.id_habit 
                WHERE h.id_user = $user_id AND p.tanggal = '$today' AND p.status = 'selesai'";
$result_today = $conn->query($query_today);
$today_complete = $result_today->fetch_assoc()['completed'];

// Calculate consistency (last 7 days)
$week_ago = date('Y-m-d', strtotime('-7 days'));
$query_consistency = "SELECT 
                        COUNT(DISTINCT CASE WHEN p.status = 'selesai' THEN p.id_habit END) as completed_count
                      FROM progress p
                      JOIN habits h ON p.id_habit = h.id_habit
                      WHERE h.id_user = $user_id AND p.tanggal BETWEEN '$week_ago' AND '$today'";
$result_cons = $conn->query($query_consistency);
$cons_data = $result_cons->fetch_assoc();
$total_possible = $total_habits * 7;
$consistency = $total_possible > 0 ? round(($cons_data['completed_count'] / $total_possible) * 100) : 0;

echo json_encode([
    'success' => true,
    'total_habits' => $total_habits,
    'today_complete' => $today_complete,
    'consistency' => $consistency
]);
?>