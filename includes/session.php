<?php
// Mulai session jika belum
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Jika user belum login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit;
}

// Fungsi cek role
function cekRole($role) {
    if ($_SESSION['role'] != $role) {
        die("Akses ditolak!");
    }
}
?>