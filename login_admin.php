<?php
session_start();
include 'koneksi.php'; // Pastikan ini file koneksi database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo "<script>alert('Username dan Password harus diisi.'); window.location.href='login_admin.html';</script>";
        exit;
    }

    // Prepared statement untuk menghindari SQL Injection
    $stmt = $conn->prepare("SELECT id, password FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        // Password harusnya di-hash, contoh pakai password_verify
        // Misal password di DB sudah hash, pakai:
        // if (password_verify($password, $admin['password'])) { ... }

        // Untuk demo, kita anggap password di DB plaintext (tidak disarankan)
        if ($password === $admin['password']) {
            // Update last_login ke waktu sekarang
            $now = date('Y-m-d H:i:s');
            $update = $conn->prepare("UPDATE admin SET last_login = ? WHERE id = ?");
            $update->bind_param("si", $now, $admin['id']);
            $update->execute();
            if ($update->affected_rows > 0) {
    // sukses update last_login
} else {
    die("Gagal update last_login, cek query atau database!");
}
            $_SESSION['admin'] = $username;
            $_SESSION['admin_id'] = $admin['id'];

            header("Location: daftar_klaim.php");
            exit;
        } else {
            echo "<script>alert('Password salah!'); window.location.href='login_admin.html';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!'); window.location.href='login_admin.html';</script>";
        exit;
    }
} else {
    header("Location: login_admin.html");
    exit;
}
