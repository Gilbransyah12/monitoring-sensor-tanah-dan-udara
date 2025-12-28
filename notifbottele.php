<?php
include 'koneksi.php';

$token = '7959391086:AAFdLS6Sz9N4e3Uw_s4y0OsuV98r9oNiuRA'; 
$chat_id = '1074636940';
$batas_kering = 35; // Di bawah 35% = terlalu kering
$flag_file = 'alert_status.txt'; // File status alert

// Ambil data terbaru dari database
$sql = "SELECT * FROM data_kelembapan ORDER BY waktu DESC LIMIT 1";
$result = $koneksi->query($sql);
$data = $result->fetch_assoc();

if ($data) {
    $nilai = (int)$data['nilai'];

    // Revisi logika: nilai besar = basah → konversi persentase kelembapan
    $persen = round((1 - ($nilai / 1023)) * 100); // 0% = basah, 100% = kering

    // Cek apakah sebelumnya sudah mengirim alert
    $sudah_alert = file_exists($flag_file) ? trim(file_get_contents($flag_file)) === '1' : false;

    if ($persen < $batas_kering) {
        if (!$sudah_alert) {
            // Kirim notifikasi Telegram
            $pesan = "⚠️ Tanah terlalu kering!\nKelembapan: $persen%\nWaktu: " . date("Y-m-d H:i:s");
            file_get_contents("https://api.telegram.org/bot$token/sendMessage?chat_id=$chat_id&text=" . urlencode($pesan));

            // Simpan status sudah alert
            file_put_contents($flag_file, '1');
        }
    } else {
        // Jika kelembapan sudah normal, reset flag alert
        if ($sudah_alert) {
            file_put_contents($flag_file, '0');
        }
    }
}

$koneksi->close();
?>
