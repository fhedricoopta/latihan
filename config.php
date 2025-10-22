<?php
// ===== KONFIGURASI DATABASE =====
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user20236018"; // Menggunakan nama database yang sama dengan username

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");
?>