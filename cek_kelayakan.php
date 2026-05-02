<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'staff') {
    header("Location: login.php");
    exit();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "kelurahan";
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$id = $_GET['id'] ?? 0;
$pesan = '';
$success = false;

$sql = "SELECT * FROM bansos WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header("Location: staff_dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = htmlspecialchars($_POST['status'] ?? '');
    $catatan = htmlspecialchars($_POST['catatan'] ?? '');
    
    if ($status && ($status === 'disetujui' || $status === 'ditolak')) {
        $sql_update = "UPDATE bansos SET status_verifikasi = '$status', catatan = '$catatan', updated_at = NOW() WHERE id = '$id'";
        if (mysqli_query($conn, $sql_update)) {
            $pesan_notif = ($status === 'disetujui') 
                ? 'Pengajuan Bansos Anda telah DISETUJUI!' 
                : 'Pengajuan Bansos Anda telah DITOLAK.';
            
            if ($catatan) {
                $pesan_notif .= ' Catatan: ' . $catatan;
            }
            
            $sql_notif = "INSERT INTO notifikasi (nik, judul, pesan, tipe, status_baca, created_at) VALUES ('{$data['nik']}', 'Hasil Verifikasi Bansos', '$pesan_notif', '$status', 0, NOW())";
            @mysqli_query($conn, $sql_notif);
            
            $success = true;
            $pesan = 'Verifikasi berhasil disimpan!';
            $data['status_verifikasi'] = $status;
            $data['catatan'] = $catatan;
        } else {
            $pesan = 'Error: ' . mysqli_error($conn);
        }
    }
}

$penghasilan = $data['penghasilan_bulanan'];
$tanggungan = $data['jumlah_tanggungan'];
$status_rumah = $data['status_rumah'];

$skor = 0;
$detail_skor = [];

if ($penghasilan <= 1500000) {
    $skor += 40;
    $detail_skor[] = "Penghasilan ≤ Rp 1.500.000: +40 poin";
} elseif ($penghasilan <= 2500000) {
    $skor += 25;
    $detail_skor[] = "Penghasilan ≤ Rp 2.500.000: +25 poin";
} elseif ($penghasilan <= 3500000) {
    $skor += 10;
    $detail_skor[] = "Penghasilan ≤ Rp 3.500.000: +10 poin";
}

if ($tanggungan >= 3) {
    $skor += 30;
    $detail_skor[] = "Jumlah tanggungan ≥ 3 orang: +30 poin";
} elseif ($tanggungan >= 2) {
    $skor += 20;
    $detail_skor[] = "Jumlah tanggungan ≥ 2 orang: +20 poin";
} else {
    $skor += 10;
    $detail_skor[] = "Jumlah tanggungan 1 orang: +10 poin";
}

if ($status_rumah === 'Menumpang') {
    $skor += 30;
    $detail_skor[] = "Status rumah menumpang: +30 poin";
} elseif ($status_rumah === 'Kontrak') {
    $skor += 20;
    $detail_skor[] = "Status rumah kontrak: +20 poin";
}

$rekomendasi = $skor >= 70 ? 'Layak Menerima' : 'Kurang Layak';
$warna_rekomendasi = $skor >= 70 ? '#4caf50' : '#ff9800';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cek Kelayakan</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      margin: 0;
      padding: 20px;
      background: 
        linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
        url("assets/bg1.png") no-repeat center center fixed;
      background-size: cover;
      background-attachment: fixed;
      font-family: Arial, sans-serif;
      min-height: 100vh;
    }
    .container {
      max-width: 900px;
      margin: 0 auto;
    }
    .header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 20px;
      border-radius: 12px;
      margin-bottom: 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .header h1 {
      margin: 0;
      font-size: 24px;
    }
    .btn-kembali {
      background: white;
      color: #667eea;
      padding: 8px 16px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      text-decoration: none;
    }
    .btn-kembali:hover {
      background: #f0f0f0;
    }
    .content {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-bottom: 30px;
    }
    .card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    .card h3 {
      margin-top: 0;
      color: #333;
      border-bottom: 2px solid #667eea;
      padding-bottom: 10px;
    }
    .info-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 12px;
      padding-bottom: 12px;
      border-bottom: 1px solid #f0f0f0;
    }
    .info-label {
      font-weight: bold;
      color: #666;
    }
    .info-value {
      color: #333;
    }
    .skor-container {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      padding: 20px;
      border-radius: 12px;
      text-align: center;
      margin-bottom: 20px;
    }
    .skor-angka {
      font-size: 48px;
      font-weight: bold;
      color: #667eea;
      margin: 10px 0;
    }
    .skor-max {
      color: #666;
      font-size: 14px;
    }
    .rekomendasi {
      padding: 15px;
      border-radius: 8px;
      text-align: center;
      color: white;
      font-weight: bold;
      background: <?= $warna_rekomendasi ?>;
      margin-bottom: 20px;
    }
    .detail-skor {
      background: #f9f9f9;
      padding: 15px;
      border-radius: 8px;
      font-size: 13px;
    }
    .detail-skor div {
      margin-bottom: 8px;
      padding: 8px;
      background: white;
      border-left: 3px solid #667eea;
      padding-left: 12px;
    }
    .form-group {
      margin-bottom: 15px;
    }
    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
      color: #333;
    }
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 12px;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      box-sizing: border-box;
      font-size: 14px;
    }
    .form-group textarea {
      resize: vertical;
      min-height: 100px;
      font-family: Arial, sans-serif;
    }
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
    }
    .btn-submit {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 12px 30px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
      width: 100%;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    .pesan-sukses {
      background: #d4edda;
      color: #155724;
      padding: 12px;
      border-radius: 6px;
      margin-bottom: 20px;
      border: 1px solid #c3e6cb;
    }
    @media (max-width: 768px) {
      .content {
        grid-template-columns: 1fr;
      }
      .header {
        flex-direction: column;
        gap: 15px;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="header">
    <h1>📋 Cek Kelayakan Bansos</h1>
    <a href="staff_dashboard.php" class="btn-kembali">← Kembali</a>
  </div>

  <?php if ($success) { ?>
    <div class="pesan-sukses">✅ Verifikasi berhasil disimpan!</div>
  <?php } ?>

  <div class="content">
    <div class="card">
      <h3>👤 Data Pendaftar</h3>
      <div class="info-row">
        <span class="info-label">NIK:</span>
        <span class="info-value"><?= htmlspecialchars($data['nik']) ?></span>
      </div>
      <div class="info-row">
        <span class="info-label">Nama:</span>
        <span class="info-value"><?= htmlspecialchars($data['nama']) ?></span>
      </div>
      <div class="info-row">
        <span class="info-label">Penghasilan:</span>
        <span class="info-value">Rp <?= number_format($data['penghasilan_bulanan'], 0, ',', '.') ?></span>
      </div>
      <div class="info-row">
        <span class="info-label">Tanggungan:</span>
        <span class="info-value"><?= $data['jumlah_tanggungan'] ?> orang</span>
      </div>
      <div class="info-row">
        <span class="info-label">Status Rumah:</span>
        <span class="info-value"><?= htmlspecialchars($data['status_rumah']) ?></span>
      </div>
      <div class="info-row">
        <span class="info-label">Alamat:</span>
        <span class="info-value"><?= htmlspecialchars($data['alamat']) ?>, RT <?= $data['rt'] ?> RW <?= $data['rw'] ?></span>
      </div>
      <div class="info-row">
        <span class="info-label">No. HP:</span>
        <span class="info-value"><?= htmlspecialchars($data['no_hp']) ?></span>
      </div>
    </div>

    <div class="card">
      <h3>⭐ Penilaian Kelayakan</h3>
      <div class="skor-container">
        <div class="skor-max">Total Skor</div>
        <div class="skor-angka"><?= $skor ?></div>
        <div class="skor-max">dari 100</div>
      </div>
      <div class="rekomendasi"><?= $rekomendasi ?></div>
      <div class="detail-skor">
        <strong>Rincian Skor:</strong>
        <?php foreach ($detail_skor as $d) { ?>
          <div><?= $d ?></div>
        <?php } ?>
      </div>
    </div>
  </div>

  <div class="card">
    <h3>✅ Form Verifikasi</h3>
    <form method="POST">
      <div class="form-group">
        <label>Status Verifikasi</label>
        <select name="status" required>
          <option value="">-- Pilih Status --</option>
          <option value="disetujui">Disetujui</option>
          <option value="ditolak">Ditolak</option>
        </select>
      </div>
      <div class="form-group">
        <label>Catatan (Opsional)</label>
        <textarea name="catatan" placeholder="Masukkan catatan atau alasan verifikasi..."></textarea>
      </div>
      <button type="submit" class="btn-submit">💾 Simpan Verifikasi</button>
    </form>
  </div>
</div>

</body>
</html>
