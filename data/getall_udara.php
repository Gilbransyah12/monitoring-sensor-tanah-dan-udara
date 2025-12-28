<?php
include '../koneksi.php';
header('Content-Type: application/json');

$id_device = isset($_GET['id_device']) ? intval($_GET['id_device']) : null;

if (!$id_device) {
    echo json_encode(["error" => "id_device tidak ditemukan"]);
    exit;
}

$sql = "SELECT suhu, kelembapan_udara, waktu FROM data_udara WHERE id_device = ? ORDER BY waktu ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_device);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        "suhu" => $row["suhu"],
        "kelembapan_udara" => $row["kelembapan_udara"],
        "waktu" => $row["waktu"]
    ];
}

echo json_encode($data);

$stmt->close();
$conn->close();
?>
