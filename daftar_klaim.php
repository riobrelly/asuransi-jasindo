<?php
session_start();
include 'koneksi.php';

// Pastikan admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.html");
    exit;
}

$admin_id = $_SESSION['admin_id'];

// Ambil last_login admin dari DB (untuk cek klaim baru)
$stmt = $conn->prepare("SELECT last_login FROM admin WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$last_login = null;

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $last_login = $row['last_login'];
}

// Ambil semua data klaim untuk ditampilkan
$result_klaim = $conn->query("SELECT id, nama_lengkap, tanggal_kejadian, tanggal_pengisian FROM pengajuan_klaim ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Status Klaim - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    function checkNewClaims() {
      console.log("Memeriksa klaim baru...");
      fetch('cek_klaim_baru.php') // Pastikan ini mengarah ke file yang benar
        .then(response => {
          console.log("Status respons:", response.status); // Log status respons
          return response.json();
        })
        .then(data => {
          console.log("Data diterima:", data);
          const notification = document.getElementById('notification');
          if (data.jumlah_baru > 0) {
            notification.innerHTML = `🔔 <strong>${data.jumlah_baru} klaim baru</strong> masuk sejak Anda terakhir login.`;
            notification.style.display = 'block';
          } else {
            notification.style.display = 'none';
          }
        })
        .catch(error => console.error('Error:', error));
    }

    // Cek klaim baru setiap 30 detik
    setInterval(checkNewClaims, 30000);
  </script>
</head>

<body class="min-h-screen bg-gradient-to-br from-blue-100 to-white p-8 font-sans">

  <!-- Header -->
  <div class="flex items-center justify-between mb-8">
    <div class="flex items-center space-x-4">
      <img src="LOGO_IFG.png" alt="Logo Jasindo" class="h-14">
      <h1 class="text-3xl font-bold text-blue-800">Daftar Pengajuan Klaim</h1>
    </div>
    <a href="logout.php" class="text-blue-600 hover:underline">Keluar</a>
  </div>

  <!-- Notifikasi klaim baru -->
  <div id="notification" class="bg-yellow-100 border border-yellow-300 text-yellow-800 px-6 py-3 rounded-lg shadow mb-6" style="display: none;">
    <!-- Notifikasi akan diisi oleh JavaScript -->
  </div>

  <!-- Table Card -->
  <div class="bg-white shadow-lg rounded-lg overflow-hidden">
    <table class="min-w-full table-auto">
      <thead class="bg-blue-600 text-white text-sm uppercase tracking-wider">
        <tr>
          <th class="px-6 py-3 text-left">Nama</th>
          <th class="px-6 py-3 text-left">Tanggal Pengisian</th>
          <th class="px-6 py-3 text-left">Tanggal Kejadian</th>
          <th class="px-6 py-3 text-left">Aksi</th>
        </tr>
      </thead>
      <tbody class="text-gray-700 text-sm">
        <?php while ($row = $result_klaim->fetch_assoc()): ?>
          <tr class="border-b hover:bg-gray-50 transition">
            <td class="px-6 py-4"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
            <td class="px-6 py-4"><?php echo date('d-m-Y', strtotime($row['tanggal_pengisian'])); ?></td>
            <td class="px-6 py-4"><?php echo date('d-m-Y', strtotime($row['tanggal_kejadian'])); ?></td>
            <td class="px-6 py-4">
              <a href="detail_klaim.php?id=<?php echo $row['id']; ?>" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Cek Kelengkapan Data
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <br>

  <!-- Footer -->
  <footer class="bg-white border-t border-gray-300 text-sm text-gray-600 mt-10">
    <div class="max-w-4xl mx-auto py-4 px-6 text-center">
      <p>&copy; 2025 PT Asuransi Jasa Indonesia, Hak Cipta Dilindungi Undang-undang</p>
      <p>Representative Office Asuransi Jasindo Medan, Jl. Pulau Pinang No. 4, Medan</p>
      <p>Telp. (061) 4553440, Email: medan@asuransijasindo.co.id</p>
    </div>
  </footer>

</body>
</html>
