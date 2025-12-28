<?php
// ===============================
// AUTO ARCHIVE SCRIPT WITH LOG
// ===============================

// Konfigurasi
$secretKey = "secret123"; 
$logFile   = __DIR__ . "/autoarchive.log"; // simpan di folder yang sama

// Fungsi untuk tulis log
function writeLog($message) {
    global $logFile;
    $time = date("Y-m-d H:i:s");
    file_put_contents($logFile, "[$time] $message" . PHP_EOL, FILE_APPEND);
}

// Proteksi sederhana dengan key
if (!isset($_GET['key']) || $_GET['key'] !== $secretKey) {
    writeLog("❌ Unauthorized access attempt!");
    die("Unauthorized access!");
}

include 'koneksi.php'; // Pastikan $conn adalah koneksi aktif MySQL

// ===============================
// AUTO ARSIP DATA KELEMBAPAN TANAH
// ===============================
$sql = "SELECT * FROM data_kelembapan WHERE waktu < NOW() - INTERVAL 7 DAY";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $count = 0;
    while ($row = $result->fetch_assoc()) {
        // Simpan ke tabel arsip kelembapan
        $insert = $conn->prepare("INSERT INTO kelembapanarsip (nilai, waktu) VALUES (?, ?)");
        $insert->bind_param("is", $row['nilai'], $row['waktu']);
        $insert->execute();

        // Hapus dari tabel utama
        $delete = $conn->prepare("DELETE FROM data_kelembapan WHERE id = ?");
        $delete->bind_param("i", $row['id']);
        $delete->execute();
        $count++;
    }
    echo "✅ $count data kelembapan tanah diarsipkan.<br>";
    writeLog("✅ $count data kelembapan tanah diarsipkan.");
} else {
    echo "ℹ️ Tidak ada data kelembapan tanah yang perlu diarsipkan.<br>";
    writeLog("ℹ️ Tidak ada data kelembapan tanah yang perlu diarsipkan.");
}

// ===============================
// AUTO ARSIP DATA UDARA
// ===============================
$sql = "SELECT * FROM data_udara WHERE waktu < NOW() - INTERVAL 7 DAY";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $count = 0;
    while ($row = $result->fetch_assoc()) {
        // Simpan ke tabel arsip udara
        $insert = $conn->prepare("INSERT INTO kelembapanarsip_udara (suhu, kelembapan, waktu) VALUES (?, ?, ?)");
        $insert->bind_param("dds", $row['suhu'], $row['kelembapan'], $row['waktu']);
        $insert->execute();

        // Hapus dari tabel utama
        $delete = $conn->prepare("DELETE FROM data_udara WHERE id = ?");
        $delete->bind_param("i", $row['id']);
        $delete->execute();
        $count++;
    }
    echo "✅ $count data udara diarsipkan.<br>";
    writeLog("✅ $count data udara diarsipkan.");
} else {
    echo "ℹ️ Tidak ada data udara yang perlu diarsipkan.<br>";
    writeLog("ℹ️ Tidak ada data udara yang perlu diarsipkan.");
}

$conn->close();
writeLog("=== Autoarchive job selesai ===");
?>
