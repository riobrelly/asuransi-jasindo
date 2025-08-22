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
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Asuransi Jasindo</title>
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-white text-gray-800 font-sans">

    <!-- Navbar -->
    <nav class="bg-[#0047AB] px-8 py-4 flex justify-between items-center shadow-md">
      <div class="flex items-center space-x-3">
        <img src="jasindo_white.png" alt="Logo Jasindo" class="h-14 w-auto" />
      </div>
      <div class="space-x-8 text-white text-sm font-semibold">
        <a href="#" class="hover:underline hover:text-gray-200 transition">HOME</a>
        <a href="form_klaim.html" class="hover:underline hover:text-gray-200 transition">PENGAJUAN</a>
        <a href="login.html" class="hover:underline hover:text-gray-200 transition">LOGOUT</a>
    </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-blue-100 to-white opacity-50 pointer-events-none"></div>

      <div class="relative px-4 py-12 md:py-20 flex justify-center z-10">
        <div class="bg-white rounded-2xl p-6 md:p-10 max-w-3xl w-full shadow-xl border border-gray-200">

          

          <!-- Konten Utama -->
          <div class="flex flex-col md:flex-row md:justify-between items-start md:items-center gap-6">
            <div class="flex-1">
              <h2 class="text-3xl md:text-4xl font-extrabold text-[#0047AB] mb-2">
                Asuransi Kendaraan Bermotor
              </h2>
              <p class="text-gray-700 mb-6 text-base md:text-lg">
                Lindungi kendaraan Anda dengan Asuransi Jasindo
              </p>

              <!-- Form Cek Status Klaim -->
              <form method="post" class="mt-6">
                <label for="nomor_registrasi" class="block mb-2 font-semibold">Cek Status Pengajuan Anda</label>
                <input type="text" name="nomor_registrasi" id="nomor_registrasi"
                  placeholder="Masukkan Nomor Polis Klaim Anda"
                  class="w-full p-3 rounded border border-gray-300 text-black" required>
                <button type="submit"
                  class="bg-blue-600 mt-4 px-6 py-2 rounded hover:bg-blue-700 text-white font-semibold">
                  Cek Status
                </button>
              </form>
            </div>

            <div class="flex-shrink-0 text-center">
              <img src="LOGO_IFG.png" alt="Logo IFG" class="h-20 mx-auto mb-2" />
            </div>
          </div>

    <!-- Hasil Pencarian -->
    <?php if ($statusInfo !== null): ?>
      <section class="flex justify-center px-4 pb-16">
        <div class="mt-4 w-full max-w-6xl bg-white p-6 shadow rounded border border-gray-200 overflow-x-auto">
          <h3 class="text-xl font-semibold mb-4 text-[#0047AB]">Hasil Pencarian Klaim</h3>
          <?php if (count($statusInfo) > 0): ?>
            <table class="w-full table-auto border-collapse border border-gray-300">
              <thead class="bg-gray-100">
                <tr>
                  <th class="px-4 py-2 border">Tgl_Pengajuan</th>
                  <th class="px-4 py-2 border">Nama</th>
                  <th class="px-4 py-2 border">Jenis</th>
                  <th class="px-4 py-2 border">No Polis</th>
                  <th class="px-4 py-2 border">Status</th>
                  <th class="px-4 py-2 border">Keterangan</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($statusInfo as $row): ?>
                  <tr class="text-center border-t">
                    <td class="px-4 py-2 border">
                      <?= date('d-m-Y', strtotime($row['tanggal_pengisian'])) ?>
                    </td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['jenis_kendaraan']) ?></td>
                    <td class="px-4 py-2 border"><?= htmlspecialchars($row['nomor_polis']) ?></td>
                    <td class="px-4 py-2 border">
                      <span class="inline-block px-2 py-1 rounded-full text-sm font-semibold
                        <?= $row['status'] === 'Diterima' ? 'bg-green-100 text-green-800' :
                            ($row['status'] === 'Ditolak' ? 'bg-red-100 text-red-800' :
                            'bg-yellow-100 text-yellow-800') ?>">
                        <?= htmlspecialchars($row['status']) ?>
                      </span>
                    </td>
                    <td class="px-4 py-2 border text-left"><?= htmlspecialchars($row['keterangan']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>

          <?php else: ?>
            <p class="text-red-600">Data tidak ditemukan untuk nomor registrasi tersebut.</p>
          <?php endif; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- Catatan -->
          <div class="border-l-4 border-blue-800 pl-5 mt-8 text-sm text-gray-700 italic bg-blue-50 py-2">
            "Pastikan Anda mengajukan klaim dalam waktu maksimal 5 hari setelah kejadian untuk memastikan klaim Anda dapat diproses."
          </div>
        </div>
      </div>
    </section>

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
