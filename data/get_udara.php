<?php
include '../koneksi.php';
header('Content-Type: application/json');

$id_device = isset($_GET['id_device']) ? intval($_GET['id_device']) : null;

if (!$id_device) {
    echo json_encode(["error" => "id_device tidak ditemukan"]);
    exit;
}

$sql = "SELECT suhu, kelembapan_udara, waktu FROM data_udara WHERE id_device = ? ORDER BY waktu DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_device);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "suhu" => $row["suhu"],
        "kelembapan_udara" => $row["kelembapan_udara"],
        "waktu" => $row["waktu"]
    ]);
} else {
    echo json_encode(["error" => "Data tidak ditemukan"]);
}

$stmt->close();
$conn->close();
?>
