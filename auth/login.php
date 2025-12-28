<?php
session_start();
require '../koneksi.php'; // koneksi ke database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim(htmlspecialchars($_POST["username"]));
    $password = trim($_POST["password"]);

    if (empty($username) || empty($password)) {
        echo "❌ Username dan Password wajib diisi!";
        exit;
    }

    // Ambil data user dari database
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            // Arahkan sesuai role
            if ($user["role"] === "admin") {
                header("Location: ../pages/dashboard.php"); // dashboard admin
                exit();
            } else {
                header("Location: ../pages/dashboard.php"); // dashboard user biasa
                exit();
            }
        } else {
            echo "❌ Password salah!<br><a href='form_login.php'>🔙 Coba lagi</a>";
        }
    } else {
        echo "❌ Username tidak ditemukan!<br><a href='form_login.php'>🔙 Coba lagi</a>";
    }

    $stmt->close();
    $conn->close();
} else {
    // Jika akses langsung ke file login.php tanpa POST
    header("Location: form_login.php");
    exit();
}
