<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Status Klaim</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-100">
  <h2 class="text-2xl font-bold mb-4">Daftar Pengajuan Klaim</h2>
  <table class="table-auto w-full bg-white shadow rounded">
    <thead>
      <tr class="bg-blue-600 text-white">
        <th class="px-4 py-2">Nama</th>
        <th class="px-4 py-2">Jenis</th>
        <th class="px-4 py-2">No Polis</th>
        <th class="px-4 py-2">Status</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $result = $conn->query("SELECT * FROM pengajuan_klaim ORDER BY id DESC");
      while ($row = $result->fetch_assoc()) {
        echo "<tr class='border-b'>
                <td class='px-4 py-2'>{$row['nama_lengkap']}</td>
                <td class='px-4 py-2'>{$row['jenis_kendaraan']}</td>
                <td class='px-4 py-2'>{$row['nomor_polis']}</td>
                <td class='px-4 py-2'>{$row['status']}</td>
              </tr>";
      }
      ?>
    </tbody>
  </table>
</body>
</html>
