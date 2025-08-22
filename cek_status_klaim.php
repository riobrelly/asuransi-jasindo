<?php
include 'config.php';
session_start();

$statusInfo = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nomor = $_POST['nomor_registrasi'];

    $stmt = $conn->prepare("SELECT * FROM pengajuan_klaim WHERE nomor_polis = ?");
    $stmt->bind_param("s", $nomor);
    $stmt->execute();
    $result = $stmt->get_result();

    $statusInfo = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Status Pengajuan Klaim</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen flex flex-col items-center justify-center">

    <!-- Header Menu -->
    <div class="w-full bg-blue-900 text-white py-4 flex justify-between px-10 items-center">
        <div class="text-xl font-semibold">asuransi <span class="text-orange-400">jasindo</span></div>
        <div class="space-x-6">
            <a href="index.html" class="hover:underline">HOME</a>
            <a href="cek_status_klaim.php" class="hover:underline">STATUS</a>
            <a href="form_klaim.php" class="hover:underline">PENGAJUAN</a>
            
        </div>
    </div>

    <!-- Kontainer Form -->
    <div class="bg-blue-900 text-white mt-12 rounded-xl shadow-lg w-[400px] p-6 relative">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold">Bagaimana Status Pengajuan Klaim Saya</h2>
            <img src="jasindo_white.png" class="w-20 h-auto" alt="Jasindo">
        </div>
        <form method="post" class="mt-6">
            <label for="nomor_registrasi" class="block mb-2">Nomor Polis</label>
            <input type="text" name="nomor_registrasi" id="nomor_registrasi" placeholder="Masukkan Nomor Polis Klaim Anda"
                class="w-full p-3 rounded text-black" required>
            <button type="submit" class="bg-blue-500 mt-4 px-6 py-2 rounded hover:bg-blue-600 text-white font-semibold">
                Masuk
            </button>
        </form>
    </div>

    <!-- Hasil Pencarian -->
    <?php if ($statusInfo !== null): ?>
        <div class="mt-8 w-[600px] bg-white p-6 shadow rounded">
            <h3 class="text-lg font-semibold mb-4">Hasil Pencarian</h3>
            <?php if (count($statusInfo) > 0): ?>
                <table class="w-full table-auto border">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">Jenis</th>
                            <th class="px-4 py-2">No Polis</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($statusInfo as $row): ?>
                            <tr class="text-center border-t">
                                <td class="px-4 py-2"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                <td class="px-4 py-2"><?= htmlspecialchars($row['jenis_kendaraan']) ?></td>
                                <td class="px-4 py-2"><?= htmlspecialchars($row['nomor_polis']) ?></td>
                                <td class="px-4 py-2"><?= htmlspecialchars($row['status']) ?></td>
                                <td class="px-4 py-2 text-left"><?= htmlspecialchars($row['keterangan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-red-600">Data tidak ditemukan untuk nomor registrasi tersebut.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</body>
</html>
