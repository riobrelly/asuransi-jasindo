<?php
$host = "localhost";
$user = "root"; // default user phpMyAdmin
$password = ""; // default tanpa password jika belum diubah
$database = "jasindo_db"; // ganti dengan nama database kamu

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
