<?php
session_start();

// Cek apakah user sudah login dan punya role "user"
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "user") {
    header("Location: form_login.php"); // arahkan ke halaman login
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
</head>
<body>
    <h2>Halo, <?= htmlspecialchars($_SESSION['username']) ?>! Ini user dashboard.</h2>
</body>
</html>
