<?php
include 'config.php'; // file koneksi database
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pengajuan Klaim</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 30px;
    }
    .container {
      max-width: 600px;
      margin: 0 auto;
    }
    .alert {
      padding: 20px;
      margin-top: 30px;
      border-radius: 8px;
      font-size: 16px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
    }
    .alert-success {
      background-color: #d1e7dd;
      border-left: 6px solid #198754;
      color: #0f5132;
    }
    .alert-error {
      background-color: #f8d7da;
      border-left: 6px solid #dc3545;
      color: #842029;
    }
    .alert a {
      color: #0c63e4;
      font-weight: bold;
      text-decoration: none;
    }
    .alert a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container">
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama_lengkap     = $_POST['nama_lengkap'];
  $alamat           = $_POST['alamat'];
  $nomor_hp         = $_POST['nomor_hp'];
  $jenis_kendaraan  = $_POST['jenis_kendaraan'];
  $merek_kendaraan  = $_POST['merek_kendaraan'];
  $tahun_kendaraan  = $_POST['tahun_kendaraan'];
  $nomor_polis      = $_POST['nomor_polis'];
  $tanggal_kejadian = $_POST['tanggal_kejadian'];
  $lokasi_kejadian  = $_POST['lokasi_kejadian'];
  $kronologi        = $_POST['kronologi'];

  // Fungsi upload file
  $target_dir = "uploads/";

  function uploadFile($fieldName, $label = '') {
    global $target_dir;
    $original = basename($_FILES[$fieldName]['name']);
    $filename = $label . '_' . time() . '_' . $original;
    $target_file = $target_dir . $filename;

    if (move_uploaded_file($_FILES[$fieldName]['tmp_name'], $target_file)) {
      return $filename;
    } else {
      return '';
    }
  }

  // Upload semua foto
  $foto_depan     = uploadFile('foto_depan', 'depan');
  $foto_belakang  = uploadFile('foto_belakang', 'belakang');
  $foto_kiri      = uploadFile('foto_kiri', 'kiri');
  $foto_kanan     = uploadFile('foto_kanan', 'kanan');
  $foto_sim       = uploadFile('foto_sim', 'sim');

  if (!$foto_depan || !$foto_belakang || !$foto_kiri || !$foto_kanan || !$foto_sim) {
    echo "<div class='alert alert-error'>❌ Gagal mengupload semua file. Pastikan file yang dikirim valid.</div>";
    exit;
  }

  // Simpan ke database
  $sql = "INSERT INTO pengajuan_klaim 
    (nama_lengkap, alamat, nomor_hp, jenis_kendaraan, merek_kendaraan, tahun_kendaraan, nomor_polis,
     foto_depan, foto_belakang, foto_kiri, foto_kanan, foto_sim,
     tanggal_kejadian, lokasi_kejadian, kronologi, status)
    VALUES (
     '$nama_lengkap', '$alamat', '$nomor_hp', '$jenis_kendaraan', '$merek_kendaraan', '$tahun_kendaraan', '$nomor_polis',
     '$foto_depan', '$foto_belakang', '$foto_kiri', '$foto_kanan', '$foto_sim',
     '$tanggal_kejadian', '$lokasi_kejadian', '$kronologi', 'Diajukan')";

  if ($conn->query($sql) === TRUE) {
    echo "<div class='alert alert-success'>
            ✅ Data berhasil disimpan.<br>
            <a href='index.php'>Lihat status klaim</a>
          </div>";
  } else {
    if ($conn->errno == 1062) {
      echo "<div class='alert alert-error'>
              ❌ Nomor polis <strong>$nomor_polis</strong> sudah digunakan. Silakan gunakan nomor polis yang berbeda atau cek status klaim Anda.
            </div>";
    } else {
      echo "<div class='alert alert-error'>
              ❌ Terjadi kesalahan: " . htmlspecialchars($conn->error) . "
            </div>";
    }
  }
}
?>
</div>

</body>
</html>
