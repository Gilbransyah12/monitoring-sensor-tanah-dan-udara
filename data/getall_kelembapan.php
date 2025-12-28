<?php
include '../koneksi.php';

header('Content-Type: application/json');

$id_device = isset($_GET['id_device']) ? intval($_GET['id_device']) : null;
$limit = 10;

if (!$id_device) {
    echo json_encode(["error" => "ID device tidak valid"]);
    exit;
}

// Sekarang mengambil kedua kolom: nilai dan kelembapan_tanah
$query = "SELECT nilai, kelembapan_tanah, waktu FROM data_kelembapan WHERE id_device = ? ORDER BY waktu DESC LIMIT ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $id_device, $limit);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

$data = array_reverse($data);

echo json_encode($data);
?>