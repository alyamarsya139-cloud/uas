<?php
include "../config/koneksi.php";
session_start();

if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

$id = $_GET['id'];

// Ambil data tugas berdasarkan id
$result = mysqli_query($koneksi, "SELECT * FROM tugas WHERE id_tugas='$id'");
$data = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul     = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $deadline  = $_POST['deadline'];
    $kategori  = $_POST['kategori'];

    $sql = "UPDATE tugas 
            SET judul='$judul', deskripsi='$deskripsi', deadline='$deadline', id_kategori='$kategori'
            WHERE id_tugas='$id'";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: daftar_tugas.php");
        exit;
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

// Ambil kategori dari DB untuk dropdown
$kategori_result = mysqli_query($koneksi, "SELECT * FROM kategori");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Tugas</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <header>Edit Tugas</header>
  <div class="container">
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <form method="POST">
      <h2>Form Edit Tugas</h2>
      <input type="text" name="judul" value="<?= $data['judul'] ?>" required>
      <textarea name="deskripsi"><?= $data['deskripsi'] ?></textarea>
      <label>Deadline:</label>
      <input type="date" name="deadline" value="<?= $data['deadline'] ?>" required>
      <label>Kategori:</label>
      <select name="kategori" required>
        <?php while($row = mysqli_fetch_assoc($kategori_result)) { ?>
          <option value="<?= $row['id_kategori'] ?>" 
            <?= ($row['id_kategori'] == $data['id_kategori']) ? 'selected' : '' ?>>
            <?= $row['nama_kategori'] ?>
          </option>
        <?php } ?>
      </select>
      <button type="submit">Update</button>
    </form>
  </div>
</body>
</html>