<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    echo "<h2 style='color:red;'>❌ ID klaim tidak ditemukan.</h2>";
    exit;
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM pengajuan_klaim WHERE id = '$id'");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<h2 style='color:red;'>❌ Data klaim dengan ID $id tidak ditemukan.</h2>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Ubah Status Klaim</title>
  <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body class="bg-gray-100 py-10 px-6 font-sans">

  <div class="max-w-xl mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-xl font-semibold text-blue-700 mb-4">Ubah Status Klaim</h2>

    <form method="POST">
      <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
        <div class="mt-1"><?php echo htmlspecialchars($data['nama_lengkap']); ?></div>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Status Klaim</label>
        <select name="status" class="mt-1 block w-full border border-gray-300 rounded py-2 px-3">
          <option value="Diajukan" <?php if ($data['status'] == 'Diajukan') echo 'selected'; ?>>Diajukan</option>
          <option value="Diterima" <?php if ($data['status'] == 'Diterima') echo 'selected'; ?>>Diterima</option>
          <option value="Ditolak" <?php if ($data['status'] == 'Ditolak') echo 'selected'; ?>>Ditolak</option>
        </select>
      </div>

      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Simpan Perubahan
      </button>
    </form>
  </div>

</body>
</html>
