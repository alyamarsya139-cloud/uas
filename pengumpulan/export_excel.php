<?php
session_start();
include "../config/koneksi.php";

if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

/* Header agar browser download sebagai Excel */
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=pengumpulan_tugas.xls");
header("Cache-Control: max-age=0");
?>

<table border="1" cellspacing="0" cellpadding="5">
    <!-- Judul Laporan -->
    <tr>
        <th colspan="5" style="background-color:#D3D3D3; font-size:16px;">
            Laporan Pengumpulan Tugas
        </th>
    </tr>
    <tr>
        <td colspan="5">Dicetak pada: <?= date("d-m-Y H:i"); ?></td>
    </tr>

    <!-- Header Tabel -->
    <tr style="background-color:#87CEEB; font-weight:bold; text-align:center;">
        <th>Nama Siswa</th>
        <th>Judul Tugas</th>
        <th>Tanggal Upload</th>
        <th>Status</th>
        <th>File</th>
    </tr>

    <?php
    $result = mysqli_query($koneksi, "SELECT p.*, u.nama, t.judul 
                                     FROM pengumpulan p
                                     JOIN users u ON p.id_user=u.id_user
                                     JOIN tugas t ON p.id_tugas=t.id_tugas
                                     ORDER BY p.tanggal_upload DESC");

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>{$row['nama']}</td>
            <td>{$row['judul']}</td>
            <td>".date("d-m-Y H:i", strtotime($row['tanggal_upload']))."</td>
            <td>".ucfirst($row['status'])."</td>
            <td>{$row['file_path']}</td>
        </tr>";
    }
    ?>
</table>