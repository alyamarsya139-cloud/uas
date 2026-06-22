<?php
include "../config/koneksi.php";
session_start();

if ($_SESSION['role'] != 'siswa') {
    die("Akses ditolak!");
}

// Tangkap id_tugas dari URL (lihat_tugas.php)
$id_tugas = isset($_GET['id_tugas']) ? $_GET['id_tugas'] : null;

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_tugas = $_POST['id_tugas'];
    $id_user  = $_SESSION['id_user'];
    $file     = $_FILES['file']['name'];
    $tmp      = $_FILES['file']['tmp_name'];

    // Buat nama file unik agar tidak bentrok
    $newName = time() . "_" . $file;
    $path    = "../uploads/" . $newName;

    if (move_uploaded_file($tmp, $path)) {
        $sql = "INSERT INTO pengumpulan (id_tugas, id_user, file_path, tanggal_upload) 
                VALUES ('$id_tugas','$id_user','$newName',NOW())";
        mysqli_query($koneksi, $sql);
        echo "<p style='color:green'>Tugas berhasil diupload!</p>";
    } else {
        echo "<p style='color:red'>Upload gagal!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Upload Tugas</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <header>Upload Tugas</header>
  <div class="container">
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id_tugas" value="<?= $id_tugas ?>">
      <label>Pilih File Tugas:</label>
      <input type="file" name="file" required>
      <button type="submit">Upload</button>
    </form>
  </div>
</body>
</html>
