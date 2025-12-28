<?php
include '../koneksi.php';

header('Content-Type: application/json');

$tanggal = $_GET['tanggal'] ?? '';
$id_device = $_GET['id_device'] ?? '';

if (!$tanggal || !$id_device) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT * FROM data_udara WHERE id_device = ? AND DATE(waktu) = ? ORDER BY waktu ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $id_device, $tanggal);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'id' => $row['id'],
        'kelembapan' => $row['kelembapan'],
        'waktu' => date('H:i', strtotime($row['waktu']))
    ];
}

echo json_encode($data);
