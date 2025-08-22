<?php
include 'config.php';

$id = $_GET['id'];
$query = $conn->query("SELECT * FROM pengajuan_klaim WHERE id = $id");
$data = $query->fetch_assoc();

// Handle perubahan status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $status = $_POST['status'];
  $keterangan = $_POST['keterangan'];

  $stmt = $conn->prepare("UPDATE pengajuan_klaim SET status = ?, keterangan = ? WHERE id = ?");
  $stmt->bind_param("ssi", $status, $keterangan, $id);
  $stmt->execute();

  // Ambil ulang data setelah update
  $query = $conn->query("SELECT * FROM pengajuan_klaim WHERE id = $id");
  $data = $query->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Detail Klaim</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <style>
    @media print {
      button, form, .pt-6, .flex.justify-end, a[href="daftar_klaim.php"] {
        display: none !important;
      }
    }
  </style>
</head>
<body class="bg-gradient-to-br from-blue-100 to-white min-h-screen p-8 font-sans">

  <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-xl p-8 space-y-6">
    <h1 class="text-3xl font-bold text-blue-800 mb-4 border-b pb-2">📝 Detail Klaim Kendaraan</h1>

    
    
    <!-- Data -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700">
      <div>
        <p class="font-semibold">Nama:</p>
        <p><?= $data['nama_lengkap'] ?></p>
      </div>
      <div>
        <p class="font-semibold">Alamat:</p>
        <p><?= $data['alamat'] ?></p>
      </div>
      <div>
        <p class="font-semibold">Nomor HP:</p>
        <p><?= $data['nomor_hp'] ?></p>
      </div>
      <div>
        <p class="font-semibold">Jenis Kendaraan:</p>
        <p><?= $data['jenis_kendaraan'] ?></p>
      </div>
      <div>
        <p class="font-semibold">Merek Kendaraan:</p>
        <p><?= $data['merek_kendaraan'] ?></p>
      </div>
      <div>
        <p class="font-semibold">Tahun Kendaraan:</p>
        <p><?= $data['tahun_kendaraan'] ?></p>
      </div>
      <div>
        <p class="font-semibold">Nomor Polis:</p>
        <p><?= $data['nomor_polis'] ?></p>
      </div>
      <div>
        <p class="font-semibold">Tanggal Kejadian:</p>
        <p><?= date('d-m-Y', strtotime($data['tanggal_kejadian'])) ?></p>
      </div>
        <div>
            <p class="font-semibold">Tanggal Pengisian:</p>
            <p><?= date('d-m-Y', strtotime($data['tanggal_pengisian'])) ?></p>
            </div>

      <div>
        <p class="font-semibold">Lokasi Kejadian:</p>
        <p><?= $data['lokasi_kejadian'] ?></p>
      </div>
      <div class="md:col-span-2">
        <p class="font-semibold">Kronologi:</p>
        <p><?= nl2br($data['kronologi']) ?></p>
      </div>
      <div>
        <p class="font-semibold">Status Saat Ini:</p>
        <span class="inline-block mt-1 px-3 py-1 text-sm font-medium rounded-full 
          <?= $data['status'] === 'Diterima' ? 'bg-green-100 text-green-800' : 
               ($data['status'] === 'Ditolak' ? 'bg-red-100 text-red-800' : 
               'bg-yellow-100 text-yellow-800') ?>">
          <?= $data['status'] ?>
        </span>
      </div>
      <div>
        <p class="font-semibold">Keterangan:</p>
        <p><?= $data['keterangan'] ?: '-' ?></p>
      </div>
      <div class="md:col-span-2">
  <p class="font-semibold mb-2">Foto Kendaraan:</p>
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
  <?php
    $fotoPosisi = [
      'depan' => $data['foto_depan'],
      'belakang' => $data['foto_belakang'],
      'kiri' => $data['foto_kiri'],
      'kanan' => $data['foto_kanan']
    ];
    foreach ($fotoPosisi as $posisi => $namaFile):
  ?>
    <div>
      <p class="text-sm font-medium mb-1 capitalize"><?= ucfirst($posisi) ?></p>
      <?php if (!empty($namaFile)): ?>
        <img src="uploads/<?= htmlspecialchars($namaFile) ?>" alt="Foto <?= $posisi ?>" class="w-full h-auto rounded shadow border">
      <?php else: ?>
        <p class="italic text-gray-500">Tidak ada foto</p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>

</div>


    <!-- Form Ubah Status -->
    <form method="POST" class="mt-8 border-t pt-6">
      <h2 class="text-xl font-semibold mb-4 text-blue-700">⚙️ Ubah Status Pengajuan</h2>

      <div class="mb-4">
        <label class="block mb-1 font-medium">Status:</label>
        <select name="status" required class="w-full border rounded px-4 py-2">
          <option value="">-- Pilih Status --</option>
          <option value="Diterima" <?= $data['status'] === 'Diterima' ? 'selected' : '' ?>>Diterima</option>
          <option value="Ditolak" <?= $data['status'] === 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
        </select>
      </div>
      <div class="mb-4">
        <label class="block mb-1 font-medium">Keterangan (opsional):</label>
        <textarea name="keterangan" rows="3" class="w-full border rounded px-4 py-2"><?= htmlspecialchars($data['keterangan']) ?></textarea>
      </div>
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
       
        💾 Simpan Perubahan
      </button>
<div class="pt-6">
<a href="daftar_klaim.php" class="text-blue-600 hover:underline">← Kembali ke Daftar Klaim</a>
</div>
  </div>
  <div>
        <p class="flex justify-start mt-6">
        <button onclick="window.print()"
          class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded shadow flex items-center gap-2">
          🖨️ Print
        </button>
      </div>
      
    </form>
    
    
    <!-- Tombol Print dan Download PDF -->

    <script>
    async function generatePDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        const content = document.getElementById("detail-klaim");
        if (!content) return alert("Elemen detail klaim tidak ditemukan.");

        const text = content.innerText;
        const lines = doc.splitTextToSize(text, 180); // Max width
        doc.text(lines, 15, 20);

        doc.save("detail_klaim.pdf");
  }
</script>

</body>
</html>
