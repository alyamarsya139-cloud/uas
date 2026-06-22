<?php
include "../config/koneksi.php";
session_start();

if ($_SESSION['role'] != 'siswa') {
    die("Akses ditolak!");
}

$id_user = $_SESSION['id_user'];

// Ambil daftar tugas
$result = mysqli_query($koneksi, "SELECT t.*, k.nama_kategori 
                                  FROM tugas t 
                                  LEFT JOIN kategori k ON t.id_kategori=k.id_kategori");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Daftar Tugas</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <header>Daftar Tugas</header>
  <nav>
    <a href="../dashboard_siswa.php">Dashboard</a>
    <a href="lihat_tugas.php">Daftar Tugas</a>
    <a href="../logout.php">Logout</a>
  </nav>
  <div class="container">
    <table>
      <tr>
        <th>Judul</th>
        <th>Deskripsi</th>
        <th>Deadline</th>
        <th>Kategori</th>
        <th>Aksi</th>
      </tr>
      <?php while($row = mysqli_fetch_assoc($result)) { 
        // cek apakah siswa sudah upload tugas ini
        $cek = mysqli_query($koneksi, "SELECT * FROM pengumpulan 
                                       WHERE id_tugas='{$row['id_tugas']}' 
                                       AND id_user='$id_user'");
        $pengumpulan = mysqli_fetch_assoc($cek);

        // cek deadline
        $deadline = strtotime($row['deadline']);
        $now      = time();
        $selisih  = $deadline - $now;
      ?>
      <tr>
        <td><?= $row['judul'] ?></td>
        <td><?= $row['deskripsi'] ?></td>
        <td><?= $row['deadline'] ?></td>
        <td><?= $row['nama_kategori'] ?></td>
        <td>
          <?php if($pengumpulan) { ?>
            <!-- Jika sudah upload -->
            <a class="action-btn download" href="../uploads/<?= $pengumpulan['file_path'] ?>" target="_blank">Download</a>
            <?php 
              if ($pengumpulan['status'] == 'menunggu') echo "<span style='color:orange'>Menunggu</span>";
              elseif ($pengumpulan['status'] == 'diterima') echo "<span style='color:green'>Diterima</span>";
              else echo "<span style='color:red'>Revisi</span>";
            ?>
          <?php } else { ?>
            <!-- Jika belum upload -->
            <?php if($now > $deadline) { ?>
              <span style="color:red; font-weight:bold;">Lewat Deadline</span>
            <?php } elseif($selisih <= 86400) { ?>
              <a class="action-btn upload" href="../pengumpulan/upload_tugas.php?id_tugas=<?= $row['id_tugas'] ?>">Upload Tugas</a>
              <br><span style="color:orange; font-weight:bold;">Ingat Deadline!</span>
            <?php } else { ?>
              <a class="action-btn upload" href="../pengumpulan/upload_tugas.php?id_tugas=<?= $row['id_tugas'] ?>">Upload Tugas</a>
            <?php } ?>
          <?php } ?>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</body>
</html>