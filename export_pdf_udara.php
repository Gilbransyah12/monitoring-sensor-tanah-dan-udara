<?php
require('fpdf/fpdf.php');
session_start();

// Proteksi akses: hanya admin yang bisa mengakses
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "admin") {
    header("Location: auth/form_login.php");
    exit();
}

include 'koneksi.php';

// Ambil parameter dari URL
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$id_device = isset($_GET['device']) ? (int)$_GET['device'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : null;

// Query data dari tabel udara
$query = "SELECT id, id_device, suhu, kelembapan_udara, waktu
          FROM data_udara
          WHERE DATE(waktu) = '$tanggal'
          AND id_device = $id_device
          ORDER BY waktu ASC";
if ($limit) {
    $query .= " LIMIT $limit";
}
$result = mysqli_query($conn, $query);

// Buat PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

// Judul
$pdf->Cell(0,10,"Transkrip Data Udara - Tanggal: $tanggal | Device: ESP$id_device",0,1,'C');
$pdf->Ln(5);

// Header tabel
$pdf->SetFont('Arial','B',10);
$pdf->Cell(15,10,'ID',1,0,'C');
$pdf->Cell(25,10,'Device',1,0,'C');
$pdf->Cell(40,10,'Suhu (°C)',1,0,'C');
$pdf->Cell(40,10,'Kelembapan (%)',1,0,'C');
$pdf->Cell(60,10,'Waktu',1,1,'C');

// Isi tabel
$pdf->SetFont('Arial','',10);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Membulatkan nilai suhu dan kelembapan_udara
        $suhu_bulat = round($row['suhu']);
        $kelembapan_bulat = round($row['kelembapan_udara']);

        $pdf->Cell(15,8,$row['id'],1,0,'C');
        $pdf->Cell(25,8,'ESP'.$row['id_device'],1,0,'C');
        $pdf->Cell(40,8,$suhu_bulat." °C",1,0,'C');
        $pdf->Cell(40,8,$kelembapan_bulat."%",1,0,'C');
        $pdf->Cell(60,8,$row['waktu'],1,1,'C');
    }
} else {
    $pdf->Cell(180,10,'Tidak ada data yang ditemukan',1,1,'C');
}

// Output PDF (langsung download)
$pdf->Output('D', "transkrip_udara_{$tanggal}_ESP{$id_device}.pdf");
?>