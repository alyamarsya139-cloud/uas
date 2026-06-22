<?php
session_start();
include "config/koneksi.php";

if ($_SESSION['role'] != 'siswa') {
    die("Akses ditolak!");
}

$id_user = $_SESSION['id_user'];

// Ambil daftar pengumpulan tugas milik siswa ini
$result = mysqli_query($koneksi, "SELECT p.*, t.judul, t.deadline 
                                  FROM pengumpulan p
                                  JOIN tugas t ON p.id_tugas=t.id_tugas
                                  WHERE p.id_user='$id_user'");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Dashboard Siswa</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>Dashboard Siswa</header>
  <nav>
    <a href="dashboard_siswa.php">Dashboard</a>
    <a href="tugas/lihat_tugas.php">Daftar Tugas</a>
    <a href="logout.php">Logout</a>
  </nav>

  <div class="container">
    <h2>Selamat datang, <?= $_SESSION['nama'] ?></h2>
    <p>Berikut status tugas yang sudah kamu kumpulkan:</p>

    <table>
      <tr>
        <th>Judul Tugas</th>
        <th>Deadline</th>
        <th>Tanggal Upload</th>
        <th>Status</th>
        <th>File</th>
      </tr>
      <?php if(mysqli_num_rows($result) > 0) { ?>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?= $row['judul'] ?></td>
          <td><?= $row['deadline'] ?></td>
          <td><?= $row['tanggal_upload'] ?></td>
          <td>
            <?php 
              if ($row['status'] == 'menunggu') echo "<span style='color:orange'>Menunggu</span>";
              elseif ($row['status'] == 'diterima') echo "<span style='color:green'>Diterima</span>";
              else echo "<span style='color:red'>Revisi</span>";
            ?>
          </td>
          <td><a class="action-btn download" href="uploads/<?= $row['file_path'] ?>" target="_blank">Download</a></td>
        </tr>
        <?php } ?>
      <?php } else { ?>
        <tr><td colspan="5" style="text-align:center">Belum ada tugas yang dikumpulkan</td></tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>
