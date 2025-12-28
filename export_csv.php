<?php
session_start();

// Proteksi akses: hanya admin yang bisa mengakses
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "admin") {
    header("Location: auth/form_login.php");
    exit();
}

include 'koneksi.php';

$tanggal   = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$id_device = isset($_GET['device']) ? (int)$_GET['device'] : 1;
$limit     = isset($_GET['limit']) ? (int)$_GET['limit'] : null;

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="transkrip_tanah_'.$tanggal.'_ESP'.$id_device.'.csv"');


$output = fopen("php://output", "w");

// Header kolom
fputcsv($output, array('ID', 'Device', 'Nilai (ADC)', 'Kelembapan (%)', 'Waktu'));

// Mengambil kolom nilai (ADC) dan kelembapan_tanah
$query = "SELECT id, id_device, nilai, kelembapan_tanah, waktu
          FROM data_kelembapan
          WHERE DATE(waktu) = '$tanggal' AND id_device = $id_device
          ORDER BY waktu ASC";
if ($limit) {
    $query .= " LIMIT $limit";
}
$result = mysqli_query($conn, $query);

// Isi data ke CSV
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Membulatkan nilai kelembapan_tanah sebelum ditampilkan
        $kelembapan_tanah_bulat = round($row['kelembapan_tanah']);

        fputcsv($output, array(
            $row['id'],
            "ESP" . $row['id_device'],
            $row['nilai'],
            $kelembapan_tanah_bulat . '%',
            $row['waktu']
        ));
    }
} else {
    fputcsv($output, array('Data tidak ditemukan'));
}

fclose($output);
exit;
?>