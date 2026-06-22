<?php
session_start();
include "../config/koneksi.php";
require("../fpdf/fpdf.php");

if ($_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

$sql = "SELECT p.*, u.nama, t.judul 
        FROM pengumpulan p
        JOIN users u ON p.id_user=u.id_user
        JOIN tugas t ON p.id_tugas=t.id_tugas
        ORDER BY p.tanggal_upload DESC";
$result = mysqli_query($koneksi, $sql);

$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

// Judul
$pdf->SetFont('Arial','B',14);
$pdf->Cell(190,10,'Laporan Pengumpulan Tugas',0,1,'C');
$pdf->Ln(5);

// Header tabel dengan warna
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(200,200,255); // biru muda (R,G,B)
$pdf->Cell(50,10,'Nama Siswa',1,0,'C',true);
$pdf->Cell(60,10,'Judul Tugas',1,0,'C',true);
$pdf->Cell(40,10,'Tanggal Upload',1,0,'C',true);
$pdf->Cell(40,10,'Status',1,1,'C',true);

// Isi tabel
$pdf->SetFont('Arial','',10);
while($row = mysqli_fetch_assoc($result)) {
    $pdf->Cell(50,10,$row['nama'],1,0);
    $pdf->Cell(60,10,$row['judul'],1,0);
    $pdf->Cell(40,10,$row['tanggal_upload'],1,0);
    $pdf->Cell(40,10,ucfirst($row['status']),1,1);
}

$pdf->Output();
?>