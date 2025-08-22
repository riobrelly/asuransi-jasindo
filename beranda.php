
<?php
session_start();
include 'config.php';

// Cek apakah session login tersedia
if (!isset($_SESSION['email'])) {
    echo "Anda belum login. Silakan login terlebih dahulu.";
    exit;
}

$email = $_SESSION['email'];

// Ambil data pengguna dari tabel 'pengguna'
$stmt = $conn->prepare("SELECT * FROM pengguna WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "Data pengguna tidak ditemukan untuk email: " . htmlspecialchars($email);
    exit;
}

// Ambil riwayat klaim
$stmt2 = $conn->prepare("SELECT * FROM pengajuan_klaim WHERE email = ?");
$stmt2->bind_param("s", $email);
$stmt2->execute();
$riwayatResult = $stmt2->get_result();
$riwayat = $riwayatResult->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda Asuransi Jasindo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 p-6">

    <h1 class="text-2xl font-bold mb-6">Selamat Datang, <?= htmlspecialchars($user['nama_lengkap']) ?>!</h1>

    <!-- Profil -->
    <div class="bg-white p-6 rounded shadow-md mb-8 max-w-xl">
        <h2 class="text-xl font-semibold mb-4">Profil Anda</h2>
        <p><strong>Nama:</strong> <?= htmlspecialchars($user['nama_lengkap']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Nomor Polis:</strong> <?= htmlspecialchars($user['nomor_polis']) ?></p>
        <p><strong>No. Telepon:</strong> <?= htmlspecialchars($user['no_telepon']) ?></p>
        <p><strong>Alamat:</strong> <?= htmlspecialchars($user['alamat']) ?></p>
    </div>

    <!-- Riwayat Klaim -->
    <div class="bg-white p-6 rounded shadow-md max-w-4xl">
        <h2 class="text-xl font-semibold mb-4">Riwayat Klaim Asuransi</h2>
        <?php if (count($riwayat) > 0): ?>
            <table class="w-full table-auto border">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-4 py-2">Jenis Kendaraan</th>
                        <th class="px-4 py-2">Nomor Polis</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($riwayat as $klaim): ?>
                        <tr class="text-center border-t">
                            <td class="px-4 py-2"><?= htmlspecialchars($klaim['jenis_kendaraan']) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($klaim['nomor_polis']) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($klaim['status']) ?></td>
                            <td class="px-4 py-2 text-left"><?= htmlspecialchars($klaim['keterangan']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-gray-600 italic">Belum ada riwayat klaim.</p>
        <?php endif; ?>
    </div>

</body>
</html>
