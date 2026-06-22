<?php
include "../config/koneksi.php";
session_start();

if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul     = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $deadline  = $_POST['deadline'];
    $kategori  = $_POST['kategori'];

    $sql = "INSERT INTO tugas (judul, deskripsi, deadline, id_kategori) 
            VALUES ('$judul','$deskripsi','$deadline','$kategori')";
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
  <title>Tambah Tugas</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <header>Tambah Tugas Baru</header>
  <div class="container">
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <form method="POST">
      <h2>Form Tambah Tugas</h2>
      <input type="text" name="judul" placeholder="Judul Tugas" required>
      <textarea name="deskripsi" placeholder="Deskripsi Tugas"></textarea>
      <label>Deadline:</label>
      <input type="date" name="deadline" required>
      <label>Kategori:</label>
      <select name="kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <?php while($row = mysqli_fetch_assoc($kategori_result)) { ?>
          <option value="<?= $row['id_kategori'] ?>"><?= $row['nama_kategori'] ?></option>
        <?php } ?>
      </select>
      <button type="submit">Simpan</button>
    </form>
  </div>
</body>
</html>