<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $habit_id = (int)$_POST['habit_id'];
    $tanggal = clean_input($_POST['tanggal']);
    $status = clean_input($_POST['status']);
    
    // Verify habit ownership
    $check_query = "SELECT id_habit FROM habits WHERE id_habit = $habit_id AND id_user = $user_id";
    $check_result = $conn->query($check_query);
    
    if (!$check_result || $check_result->num_rows == 0) {
        echo json_encode(['success' => false, 'message' => 'Habit not found']);
        exit();
    }
    
    // Insert or update progress
    $query = "INSERT INTO progress (id_habit, tanggal, status) 
              VALUES ($habit_id, '$tanggal', '$status')
              ON DUPLICATE KEY UPDATE status = '$status'";
    
    if ($conn->query($query)) {
        echo json_encode(['success' => true, 'message' => 'Progress saved']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>