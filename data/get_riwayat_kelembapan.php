<?php
include '../koneksi.php';

header('Content-Type: application/json');

$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$id_device = $_GET['id_device'] ?? 'all';

if ($id_device !== 'all') {
    $sql = "SELECT id, id_device, nilai, waktu FROM data_kelembapan WHERE DATE(waktu) = ? AND id_device = ? ORDER BY waktu ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $tanggal, $id_device);
} else {
    $sql = "SELECT id, id_device, nilai, waktu FROM data_kelembapan WHERE DATE(waktu) = ? ORDER BY waktu ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $tanggal);
}

$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'id' => $row['id'],
        'id_device' => $row['id_device'],
        'nilai' => $row['nilai'],
        'waktu' => date('H:i', strtotime($row['waktu']))
    ];
}

echo json_encode($data);
