<?php
include '../koneksi.php';

header('Content-Type: application/json');

$id_device = isset($_GET['device_id']) ? intval($_GET['device_id']) : null;
if (!$id_device) {
    echo json_encode(["error" => "device_id tidak diberikan"]);
    exit;
}

$data = [];

// Ambil data kelembapan tanah
$tanahQuery = $conn->prepare("SELECT nilai AS kelembapan_tanah, waktu FROM data_kelembapan WHERE id_device = ? ORDER BY waktu ASC");
$tanahQuery->bind_param("i", $id_device);
$tanahQuery->execute();
$tanahResult = $tanahQuery->get_result();

while ($row = $tanahResult->fetch_assoc()) {
    $data[$row['waktu']]['kelembapan_tanah'] = round(100 - ($row['kelembapan_tanah'] / 1023 * 100), 2);
    $data[$row['waktu']]['waktu'] = $row['waktu'];
}

// Ambil data udara
$udaraQuery = $conn->prepare("SELECT suhu, kelembapan, waktu FROM data_udara WHERE id_device = ? ORDER BY waktu ASC");
$udaraQuery->bind_param("i", $id_device);
$udaraQuery->execute();
$udaraResult = $udaraQuery->get_result();

while ($row = $udaraResult->fetch_assoc()) {
    $data[$row['waktu']]['suhu'] = $row['suhu'];
    $data[$row['waktu']]['kelembapan_udara'] = $row['kelembapan'];
    $data[$row['waktu']]['waktu'] = $row['waktu'];
}

// Ubah ke array indeks numerik
$dataFinal = array_values($data);

echo json_encode($dataFinal);
