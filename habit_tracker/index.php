<?php
require_once 'config/database.php';

// Redirect based on login status
if (is_logged_in()) {
    redirect('pages/dashboard.php');
} else {
    redirect('auth/login.php');
}
?>