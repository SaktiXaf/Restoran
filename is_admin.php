<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi untuk mengecek apakah user adalah admin
function isAdmin() {
    return isset($_SESSION['admin_id']) && 
           !empty($_SESSION['admin_id']) && 
           isset($_SESSION['admin_email']) && 
           !empty($_SESSION['admin_email']);
}

// Mendefinisikan konstanta IS_ADMIN (untuk kompatibilitas dengan kode lama)
if (!defined('IS_ADMIN')) {
    define('IS_ADMIN', isAdmin());
}
?>
