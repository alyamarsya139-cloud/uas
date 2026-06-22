<?php
include "../config/koneksi.php";
session_start();

if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM tugas WHERE id_tugas='$id'");
header("Location: daftar_tugas.php");
?>
