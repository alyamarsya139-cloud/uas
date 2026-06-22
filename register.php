<?php
include "config/koneksi.php";
session_start();

// Hanya admin yang boleh akses
if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $nama     = $_POST['nama'];
    $role     = $_POST['role'];
    $password = $_POST['password'];

    // Hash password agar aman
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert ke database
    $sql = "INSERT INTO users (username, password, role, nama) 
            VALUES ('$username', '$hash', '$role', '$nama')";

    if (mysqli_query($koneksi, $sql)) {
        $success = "User berhasil ditambahkan!";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Register User</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>Tambah User Baru</header>
  <nav>
    <a href="dashboard_admin.php">Dashboard</a>
    <a href="tugas/daftar_tugas.php">Kelola Tugas</a>
    <a href="pengumpulan/daftar_pengumpulan.php">Lihat Pengumpulan</a>
    <a href="register.php">Tambah User</a>
    <a href="logout.php">Logout</a>
  </nav>
  <div class="container">
    <?php if(isset($success)) echo "<p style='color:green'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

    <form method="POST">
      <h2>Tambah User Baru</h2>
      <input type="text" name="username" placeholder="Username" required>
      <input type="text" name="nama" placeholder="Nama Lengkap" required>
      <select name="role" required>
        <option value="admin">Admin</option>
        <option value="siswa">Siswa</option>
      </select>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Register</button>
    </form>
  </div>
</body>
</html>
