<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];

    $stmt = $conn->prepare("UPDATE pengajuan_klaim SET status=?, keterangan=? WHERE id=?");
    $stmt->bind_param("ssi", $status, $keterangan, $id);
    $stmt->execute();
    header("Location: daftar_klaim.php");
    exit;
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    // Jika status adalah Ditolak, tampilkan form untuk mengisi keterangan
    if ($status === 'Ditolak') {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Isi Keterangan</title>
            <script src="https://cdn.tailwindcss.com"></script>
        </head>
        <body class="flex items-center justify-center min-h-screen bg-gray-100">
            <form method="POST" class="bg-white p-6 rounded shadow-md w-full max-w-md">
                <h2 class="text-lg font-semibold mb-4">Masukkan Keterangan Penolakan</h2>
                <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                <input type="hidden" name="status" value="Ditolak">
                <textarea name="keterangan" rows="4" required class="w-full p-2 border rounded mb-4" placeholder="Alasan penolakan..."></textarea>
                <div class="flex justify-between">
                    <a href="daftar_klaim.php" class="text-blue-600 hover:underline">Batal</a>
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Simpan</button>
                </div>
            </form>
        </body>
        </html>
        <?php
        exit;
    } else {
        // Jika bukan penolakan, langsung update tanpa keterangan
        $stmt = $conn->prepare("UPDATE pengajuan_klaim SET status=?, keterangan='' WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        header("Location: daftar_klaim.php");
        exit;
    }
}
?>
