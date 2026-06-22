<?php
include "../config/koneksi.php";
session_start();

if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

// Pagination setup
$limit = 5;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT p.*, u.nama, t.judul 
        FROM pengumpulan p
        JOIN users u ON p.id_user=u.id_user
        JOIN tugas t ON p.id_tugas=t.id_tugas
        WHERE u.nama LIKE '%$search%' OR t.judul LIKE '%$search%'
        ORDER BY p.tanggal_upload DESC
        LIMIT $start, $limit";
$result = mysqli_query($koneksi, $sql);

// Hitung total data
$total_result = mysqli_query($koneksi, "SELECT COUNT(*) as total 
                                        FROM pengumpulan p
                                        JOIN users u ON p.id_user=u.id_user
                                        JOIN tugas t ON p.id_tugas=t.id_tugas
                                        WHERE u.nama LIKE '%$search%' OR t.judul LIKE '%$search%'");
$total_data   = mysqli_fetch_assoc($total_result)['total'];
$total_pages  = ceil($total_data / $limit);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Daftar Pengumpulan Tugas</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <header>Daftar Pengumpulan Tugas</header>
  <nav>
    <a href="../dashboard_admin.php">Dashboard</a>
    <a href="../tugas/daftar_tugas.php">Kelola Tugas</a>
    <a href="../pengumpulan/daftar_pengumpulan.php">Lihat Pengumpulan</a>
    <a href="../register.php">Tambah User</a>
    <a href="../logout.php">Logout</a>
  </nav>
  <div class="container">
    <form method="GET" style="margin:20px 0;">
      <input type="text" name="search" placeholder="Cari nama/judul..." value="<?= $search ?>">
      <button type="submit">Cari</button>
    </form>

    <a class="action-btn download" href="export_excel.php">Export Excel</a>
    <a class="action-btn download" href="export_pdf.php" target="_blank">Export PDF</a>

    <table>
  <tr>
    <th>Nama Siswa</th>
    <th>Judul Tugas</th>
    <th>File</th>
    <th>Tanggal Upload</th>
    <th>Status</th>
  </tr>
  <?php if(mysqli_num_rows($result) > 0) { ?>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['nama'] ?></td>
      <td><?= $row['judul'] ?></td>
      <td><a class="action-btn download" href="../uploads/<?= $row['file_path'] ?>" target="_blank">Download</a></td>
      <td><?= $row['tanggal_upload'] ?></td>
      <td>
        <form method="POST" action="update_status.php" style="display:flex; gap:5px; align-items:center;">
          <input type="hidden" name="id_pengumpulan" value="<?= $row['id_pengumpulan'] ?>">
          <select name="status">
            <option value="menunggu" <?= ($row['status']=='menunggu'?'selected':'') ?>>Menunggu</option>
            <option value="diterima" <?= ($row['status']=='diterima'?'selected':'') ?>>Diterima</option>
            <option value="revisi" <?= ($row['status']=='revisi'?'selected':'') ?>>Revisi</option>
          </select>
          <button type="submit">✔</button>
        </form>
      </td>
    </tr>
    <?php } ?>
  <?php } else { ?>
    <tr><td colspan="5" style="text-align:center">Belum ada pengumpulan</td></tr>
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
