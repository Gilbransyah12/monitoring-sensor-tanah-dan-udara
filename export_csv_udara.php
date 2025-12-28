<?php
session_start();

// Proteksi akses: hanya admin yang bisa mengakses
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "admin") {
    header("Location: auth/form_login.php");
    exit();
}

include 'koneksi.php';

$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
$id_device = isset($_GET['device']) ? (int)$_GET['device'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : null;

// Query data dari tabel udara
$query = "SELECT id, id_device, suhu, kelembapan_udara, waktu
          FROM data_udara
          WHERE DATE(waktu) = '$tanggal' AND id_device = $id_device
          ORDER BY waktu ASC";
if ($limit) {
    $query .= " LIMIT $limit";
}
$result = mysqli_query($conn, $query);

// Set header untuk download file CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="transkrip_udara_'.$tanggal.'_ESP'.$id_device.'.csv"');

// Tambahkan BOM supaya Excel membaca UTF-8 dengan benar
echo "\xEF\xBB\xBF";

// Buka output sebagai file
$output = fopen('php://output', 'w');

// Header kolom (dengan simbol persen di kelembapan)
fputcsv($output, array('ID', 'ID Device', 'Suhu', 'Kelembapan Udara (%)', 'Waktu'));

// Isi data
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, array(
            $row['id'],
            'ESP'.$row['id_device'],
            round($row['suhu']),                     // suhu tanpa simbol
            round($row['kelembapan_udara']).' %',    // kelembapan dengan simbol persen
            $row['waktu']
        ));
    }
} else {
    fputcsv($output, array('Tidak ada data.'));
}

fclose($output);
exit;
?>
