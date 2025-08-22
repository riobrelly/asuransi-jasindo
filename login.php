<?php
session_start();
require 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hindari SQL Injection (opsional tapi baik)
    $email = mysqli_real_escape_string($conn, $email);

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Login dengan password plaintext (TIDAK AMAN untuk produksi!)
        if ($password === $row['password']) {
            $_SESSION['login'] = true;
            $_SESSION['email'] = $row['email'];
            header("Location: index.php"); // Ganti ke halaman setelah login
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Gagal</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold text-center text-red-600 mb-4">Login Gagal</h2>
    <p class="text-center text-gray-700 mb-6"><?= $error ?? 'Terjadi kesalahan saat login.' ?></p>
    <a href="login.html" class="block text-center bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Coba Lagi</a>
  </div>
 <!-- Footer -->
  <footer class="bg-white border-t border-gray-300 text-sm text-gray-600">
    <div class="max-w-4xl mx-auto py-4 px-6 text-center">
      <p>&copy; 2025 PT Asuransi Jasa Indonesia, Hak Cipta Dilindungi Undang-undang</p>
      <p>Representative Office Asuransi Jasindo Medan, Jl. Pulau Pinang No. 4, Medan</p>
      <p>Telp. (061) 4553440, Email: medan@asuransijasindo.co.id</p>
    </div>
  </footer>

</body>
</html>
