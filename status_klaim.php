<?php
include 'config.php';

$query = "SELECT * FROM klaim_kendaraan ORDER BY id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Status Pengajuan Klaim</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #e5e7eb;
      padding: 20px;
    }

    .container {
      max-width: 800px;
      margin: auto;
      background: white;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    .box {
      background-color: #003366;
      color: white;
      padding: 15px;
      border-radius: 15px;
      width: 48%;
    }

    .box ul {
      list-style: none;
      padding-left: 0;
      margin: 0;
    }

    .row {
      display: flex;
      justify-content: space-between;
      gap: 10px;
    }

    .ditolak {
      background: #fef2f2;
      border: 2px solid #f87171;
      color: #7f1d1d;
    }

    .ditolak h2 {
      color: #b91c1c;
    }

    .ditolak .box {
      background-color: #7f1d1d;
    }

    .progress span {
      margin-right: 5px;
    }
  </style>
</head>
<body>

<?php
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $status = $row['status'];
    $nomor = "KLM" . str_pad($row['id'], 7, '0', STR_PAD_LEFT);
    $warnaClass = strtolower($status) == 'ditolak' ? 'ditolak' : '';

    echo "<div class='container $warnaClass'>
      <h2>Status Pengajuan Klaim<br>Kendaraan Bermotor</h2>
      <div class='row'>
        <div class='box'>
          <strong>Informasi Pengajuan Klaim</strong><br><br>
          <ul>
            <li>No. Pengajuan Klaim : $nomor</li>
            <li>Nama : {$row['nama_lengkap']}</li>
            <li>Kendaraan : {$row['merek_kendaraan']} ({$row['jenis_kendaraan']})</li>
            <li>Tgl Pengajuan : " . date('d M Y', strtotime($row['tanggal_kejadian'])) . "</li>
          </ul>
        </div>
        <div class='box'>";

    if (strtolower($status) == 'ditolak') {
      echo "<strong>Status Klaim</strong><br><br>
            <p style='color: #f87171;'>🔴 Ditolak</p>
            <p>Alasan: Dokumen tidak lengkap atau tidak sesuai syarat pengajuan klaim.</p>";
    } else {
      echo "<strong>Progress Pengajuan</strong><br><br>
            <ul class='progress'>
              <li><span style='color: green;'>🟢</span> Pengajuan</li>
              <li><span style='color: " . ($status == 'Diproses' ? 'orange' : '#ccc') . ";'>🟡</span> Ditinjau</li>
              <li><span style='color: " . ($status == 'Diterima' ? 'blue' : '#ccc') . ";'>🔵</span> Disetujui</li>
              <li><span style='color: gray;'>⚪</span> Diperbaiki</li>
              <li>⚪ Selesai</li>
            </ul>";
    }

    echo "</div></div></div>";
  }
} else {
  echo "<div class='container'><h2>Tidak ada data pengajuan klaim</h2></div>";
}
?>

</body>
</html>
