<?php
session_start();
include 'koneksi.php'; // Pastikan file koneksi.php ada dan berfungsi dengan baik

// Pastikan admin sudah login
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['jumlah_baru' => 0]);
    exit;
}

$admin_id = $_SESSION['admin_id'];

// Ambil last_login admin dari DB
$stmt = $conn->prepare("SELECT last_login FROM admin WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$last_login = null;

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $last_login = $row['last_login'];
}

// Hitung jumlah klaim baru yang masuk setelah last_login
$jumlah_baru = 0;
if ($last_login) {
    $stmt2 = $conn->prepare("SELECT COUNT(*) AS jumlah_baru FROM pengajuan_klaim WHERE tanggal_pengisian > ?");
    $stmt2->bind_param("s", $last_login);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    if ($result2->num_rows === 1) {
        $data = $result2->fetch_assoc();
        $jumlah_baru = (int)$data['jumlah_baru'];
    }
}

// Mengembalikan jumlah klaim baru dalam format JSON
echo json_encode(['jumlah_baru' => $jumlah_baru]);
?>
