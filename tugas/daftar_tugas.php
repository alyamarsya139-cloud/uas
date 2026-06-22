<?php
include "../config/koneksi.php";
session_start();

if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

// Pagination setup
$limit = 5; // jumlah data per halaman
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT t.*, k.nama_kategori 
        FROM tugas t 
        LEFT JOIN kategori k ON t.id_kategori=k.id_kategori
        WHERE t.judul LIKE '%$search%'
        ORDER BY t.deadline ASC
        LIMIT $start, $limit";
$result = mysqli_query($koneksi, $sql);

// Hitung total data untuk pagination
$total_result = mysqli_query($koneksi, "SELECT COUNT(*) as total 
                                        FROM tugas 
                                        WHERE judul LIKE '%$search%'");
$total_data   = mysqli_fetch_assoc($total_result)['total'];
$total_pages  = ceil($total_data / $limit);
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
    <a href="../dashboard_admin.php">Dashboard</a>
    <a href="daftar_tugas.php">Kelola Tugas</a>
    <a href="../pengumpulan/daftar_pengumpulan.php">Lihat Pengumpulan</a>
    <a href="../register.php">Tambah User</a>
    <a href="../logout.php">Logout</a>
  </nav>
  <div class="container">
    <a class="action-btn edit" href="tambah.php">+ Tambah Tugas</a>

    <form method="GET" style="margin:20px 0;">
      <input type="text" name="search" placeholder="Cari judul..." value="<?= $search ?>">
      <button type="submit">Cari</button>
    </form>

    <table>
      <tr>
        <th>Judul</th>
        <th>Deskripsi</th>
        <th>Deadline</th>
        <th>Kategori</th>
        <th>Aksi</th>
      </tr>
      <?php if(mysqli_num_rows($result) > 0) { ?>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?= $row['judul'] ?></td>
          <td><?= $row['deskripsi'] ?></td>
          <td>
            <?php 
              // Tandai merah jika lewat deadline
              $deadline = $row['deadline'];
              if (strtotime($deadline) < time()) {
                echo "<span style='color:red;'>$deadline (Lewat)</span>";
              } else {
                echo $deadline;
              }
            ?>
          </td>
          <td><?= $row['nama_kategori'] ?></td>
          <td>
            <a class="action-btn edit" href="edit.php?id=<?= $row['id_tugas'] ?>">Edit</a>
            <a class="action-btn delete" href="hapus.php?id=<?= $row['id_tugas'] ?>" onclick="return confirm('Yakin hapus tugas ini?')">Hapus</a>
          </td>
        </tr>
        <?php } ?>
      <?php } else { ?>
        <tr><td colspan="5" style="text-align:center">Tidak ada data tugas</td></tr>
      <?php } ?>
    </table>

    <!-- Pagination -->
    <div class="pagination">
      <?php for ($i=1; $i<=$total_pages; $i++) { ?>
        <a href="?page=<?= $i ?>&search=<?= $search ?>"><?= $i ?></a>
      <?php } ?>
    </div>
  </div>
</body>
</html>
