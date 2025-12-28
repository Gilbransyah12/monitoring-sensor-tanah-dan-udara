<?php
require('fpdf/fpdf.php');

session_start();
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "admin") {
    header("Location: auth/form_login.php");
    exit();
}
include 'koneksi.php';

$tanggal   = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$id_device = isset($_GET['device']) ? (int)$_GET['device'] : 1;
$limit     = isset($_GET['limit']) ? (int)$_GET['limit'] : null;

// Mengambil kolom nilai dan kelembapan_tanah
$query = "SELECT id, id_device, nilai, kelembapan_tanah, waktu
          FROM data_kelembapan
          WHERE DATE(waktu) = '$tanggal' AND id_device = $id_device
          ORDER BY waktu ASC";
if ($limit) {
    $query .= " LIMIT $limit";
}
$result = mysqli_query($conn, $query);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Laporan Data Kelembapan Tanah', 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, "Tanggal: $tanggal | Device: ESP$id_device", 0, 1, 'C');
$pdf->Ln(5);

// Header tabel
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(15, 10, 'ID', 1, 0, 'C');
$pdf->Cell(25, 10, 'Device', 1, 0, 'C');
$pdf->Cell(30, 10, 'Nilai (ADC)', 1, 0, 'C');
$pdf->Cell(40, 10, 'Kelembapan (%)', 1, 0, 'C');
$pdf->Cell(60, 10, 'Waktu', 1, 1, 'C');

// Isi data
$pdf->SetFont('Arial', '', 10);
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Membulatkan nilai kelembapan_tanah sebelum ditampilkan
        $kelembapan_tanah_bulat = round($row['kelembapan_tanah']);

        $pdf->Cell(15, 8, $row['id'], 1, 0, 'C');
        $pdf->Cell(25, 8, "ESP" . $row['id_device'], 1, 0, 'C');
        $pdf->Cell(30, 8, $row['nilai'], 1, 0, 'C');
        $pdf->Cell(40, 8, $kelembapan_tanah_bulat . '%', 1, 0, 'C');
        $pdf->Cell(60, 8, $row['waktu'], 1, 1, 'C');
    }
} else {
    $pdf->Cell(170, 10, 'Data tidak ditemukan', 1, 1, 'C');
}

$pdf->Output('D', 'data_kelembapan.pdf');
?>