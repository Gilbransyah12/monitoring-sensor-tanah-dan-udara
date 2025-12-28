<?php
include 'koneksi.php';
header('Content-Type: application/json');

// Ambil data dari POST
$id_device        = isset($_POST['id_device']) ? intval($_POST['id_device']) : null;
$nilai_adc        = isset($_POST['nilai']) ? intval($_POST['nilai']) : null;
$kelembapan_tanah = isset($_POST['kelembapan_tanah']) ? intval($_POST['kelembapan_tanah']) : null;
$suhu             = isset($_POST['suhu']) ? floatval($_POST['suhu']) : null;
$kelembapan_udara = isset($_POST['kelembapan_udara']) ? intval($_POST['kelembapan_udara']) : null;

$response = [];

// Validasi input
if ($id_device === null) {
    $response['status'] = 'error';
    $response['message'] = 'ID Device tidak ditemukan';
    echo json_encode($response);
    exit;
}

// Simpan ke tabel data_kelembapan
$stmt1 = $conn->prepare("INSERT INTO data_kelembapan (nilai, kelembapan_tanah, id_device) VALUES (?, ?, ?)");
$stmt1->bind_param("iii", $nilai_adc, $kelembapan_tanah, $id_device);
$sukses1 = $stmt1->execute();
$stmt1->close();

// Simpan ke tabel data_udara
$stmt2 = $conn->prepare("INSERT INTO data_udara (suhu, kelembapan_udara, id_device) VALUES (?, ?, ?)");
$stmt2->bind_param("dii", $suhu, $kelembapan_udara, $id_device);
$sukses2 = $stmt2->execute();
$stmt2->close();

// Respon ke ESP
if ($sukses1 && $sukses2) {
    $response['status'] = 'success';
    $response['message'] = 'Data berhasil disimpan';
} else {
    $response['status'] = 'error';
    $response['message'] = 'Gagal menyimpan data';
}

echo json_encode($response);
$conn->close();
?>
