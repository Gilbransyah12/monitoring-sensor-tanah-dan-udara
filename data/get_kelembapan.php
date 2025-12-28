<?php
include '../koneksi.php';

header('Content-Type: application/json');

$id_device = isset($_GET['id_device']) ? intval($_GET['id_device']) : 1;

$query = "SELECT nilai, kelembapan_tanah, waktu FROM data_kelembapan WHERE id_device = ? ORDER BY waktu DESC LIMIT 1";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id_device);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "nilai" => $row["nilai"],
        "kelembapan_tanah" => $row["kelembapan_tanah"],
        "waktu" => $row["waktu"]
    ]);
} else {
    echo json_encode([
        "nilai" => null,
        "kelembapan_tanah" => null,
        "waktu" => null
    ]);
}
?>