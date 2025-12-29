<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// vključimo povezavo z bazo
require_once __DIR__ . '/../config/db.php';

// Preveri, če je uporabnik prijavljen
if (!isset($_SESSION['user_id'])) {
    header("Location: /training-app/login.php");
    exit;
    
}
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
