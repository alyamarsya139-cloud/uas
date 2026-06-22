<?php
session_start();
include "../config/koneksi.php";

if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pengumpulan = $_POST['id_pengumpulan'];
    $status         = $_POST['status'];

    $sql = "UPDATE pengumpulan SET status='$status' WHERE id_pengumpulan='$id_pengumpulan'";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: daftar_pengumpulan.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>