<?php
// Mulai session
session_start();

// Hapus semua data session
session_unset();
session_destroy();

// Arahkan pengguna kembali ke halaman daftar.php
header("Location: daftar.php");
exit();
?>