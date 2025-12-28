<?php
require 'koneksi-auth.php'; // Pastikan path-nya sesuai

$username = "admin";
$password = "admin123";
$role = "admin";

// Hash password-nya sebelum disimpan
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// SQL insert
$sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $hashedPassword, $role);

if ($stmt->execute()) {
    echo "✅ User berhasil ditambahkan!";
} else {
    echo "❌ Gagal: " . $conn->error;
}
?>
