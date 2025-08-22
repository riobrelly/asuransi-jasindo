<?php
$host = "localhost";
$user = "root";
$pass = ""; // kosongkan jika tidak ada password
$db   = "jasindo_db"; // ganti sesuai nama database Anda

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
