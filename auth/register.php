<?php
require '../koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $role = "user"; // Registrasi default sebagai user

    // Cek apakah username sudah digunakan
    $cek = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $cek->bind_param("s", $username);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
        echo "❌ Username sudah digunakan!";
    } else {
        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $hashed, $role);
        if ($stmt->execute()) {
            echo "✅ Registrasi berhasil! <a href='form_login.php'>Login di sini</a>";
        } else {
            echo "❌ Gagal mendaftar: " . $conn->error;
        }
        $stmt->close();
    }

    $cek->close();
    $conn->close();
}
?>
