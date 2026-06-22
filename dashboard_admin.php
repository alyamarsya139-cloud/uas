<?php
session_start();
include "config/koneksi.php";

if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>Dashboard Admin</header>
  <nav>
    <a href="dashboard_admin.php">Dashboard</a>
    <a href="tugas/daftar_tugas.php">Kelola Tugas</a>
    <a href="pengumpulan/daftar_pengumpulan.php">Lihat Pengumpulan</a>
    <a href="register.php">Tambah User</a>
    <a href="logout.php">Logout</a>
  </nav>

  <div class="container">
    <h2>Selamat datang, <?= $_SESSION['nama'] ?></h2>
    <p>Gunakan menu di atas untuk mengelola sistem pengumpulan tugas.</p>

    <section>
      <h3>Ringkasan</h3>
      <?php
      // Hitung jumlah tugas
      $jumlah_tugas = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tugas"))['total'];
      // Hitung jumlah pengumpulan
      $jumlah_pengumpulan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengumpulan"))['total'];
      // Hitung jumlah siswa
      $jumlah_siswa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE role='siswa'"))['total'];
      ?>
      <ul>
        <li>Total Tugas: <strong><?= $jumlah_tugas ?></strong></li>
        <li>Total Pengumpulan: <strong><?= $jumlah_pengumpulan ?></strong></li>
        <li>Total Siswa: <strong><?= $jumlah_siswa ?></strong></li>
      </ul>
    </section>
  </div>
</body>
</html>
