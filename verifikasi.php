<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'staff'){
   header("Location: login.php");
   exit;
}

$conn = mysqli_connect("localhost","root","","kelurahan");
if (!$conn) die("Koneksi gagal");

$id = $_GET['id'];
$bansos = mysqli_query($conn, "SELECT * FROM bansos WHERE id='$id'");
$data = mysqli_fetch_assoc($bansos);

if(!$data) {
    die("Data tidak ditemukan");
}

$pesan = "";

function cekKelayakan($penghasilan, $tanggungan) {
    $batas_penghasilan = 2000000;
    $batas_tanggungan = 3;
    return ($penghasilan <= $batas_penghasilan && $tanggungan <= $batas_tanggungan) ? "Layak" : "Tidak Layak";
}

$kelayakan = cekKelayakan($data['penghasilan_bulanan'], $data['jumlah_tanggungan']);

if(isset($_POST['update'])){
    $status_verifikasi = $_POST['status_verifikasi'];
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    
    $update = mysqli_query($conn, "UPDATE bansos SET status_verifikasi='$status_verifikasi', catatan='$catatan', kelayakan='$kelayakan' WHERE id='$id'");
    
    if($update){
        $pesan = "<div style='color:green; padding:10px; background:#d4edda; border-radius:5px;'>✓ Data berhasil diupdate</div>";
        header("Refresh:2; url=staff_dashboard.php");
    } else {
        $pesan = "<div style='color:red; padding:10px; background:#f8d7da; border-radius:5px;'>❌ Gagal update data</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Verifikasi Bansos</title>
<style>
  body { 
    font-family: Arial, sans-serif; 
    margin: 20px; 
    background: #f5f5f5; 
  }
  .container { 
    background: white; 
    padding: 30px; 
    border-radius: 8px; 
    max-width: 700px; 
    margin: auto; 
    box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
  }
  h2 { 
    color: #333; 
  }
  .info { 
    background: #e7f3ff; 
    padding: 15px; 
    border-radius: 5px; 
    margin-bottom: 20px; 
  }
  .info p { 
    margin: 8px 0; 
  }
  .form-group { 
    margin-bottom: 15px; 
  }
  label { 
    display: block; 
    font-weight: bold; 
    margin-bottom: 5px; 
  }
  input, select, textarea { 
    width: 100%; 
    padding: 10px; 
    border: 1px solid #ccc; 
    border-radius: 5px; 
    font-size: 14px; 
    box-sizing: border-box; 
  }
  textarea { 
    resize: vertical; 
    min-height: 80px; 
  }
  .btn-group { 
    display: flex; 
    gap: 10px; 
  }
  button { 
    padding: 12px 20px; 
    background: #4d8eff; 
    color: white; 
    border: none; 
    border-radius: 5px; 
    cursor: pointer; 
    font-weight: bold; 
  }
  button:hover { 
    background: #3b73db; 
  }
  .btn-batal { 
    background: #6c757d; 
  }
  .btn-batal:hover { 
    background: #5a6268; 
  }
  .kelayakan { 
    padding: 15px; 
    background: #fff3cd; 
    border-radius: 5px; 
    margin-bottom: 20px; 
    font-weight: bold; 
    font-size: 16px; 
  }
  .kelayakan.layak { 
    background: #d4edda; 
    color: #155724; 
  }
  .kelayakan.tidak-layak { 
    background: #f8d7da; 
    color: #721c24; 
  }
</style>
</head>
<body>

<div class="container">
  <h2>Form Verifikasi Bansos</h2>
  
  <?= $pesan; ?>
  
  <div class="info">
    <p><strong>NIK:</strong> <?= $data['nik']; ?></p>
    <p><strong>Nama:</strong> <?= $data['nama']; ?></p>
    <p><strong>Penghasilan Bulanan:</strong> Rp <?= number_format($data['penghasilan_bulanan'], 0, ',', '.'); ?></p>
    <p><strong>Jumlah Tanggungan:</strong> <?= $data['jumlah_tanggungan']; ?> orang</p>
  </div>

  <div class="kelayakan <?= $kelayakan == 'Layak' ? 'layak' : 'tidak-layak'; ?>">
    Status Kelayakan: <strong><?= $kelayakan; ?></strong>
  </div>

  <form method="post" action="">
    <div class="form-group">
      <label for="status">Status Verifikasi:</label>
      <select name="status_verifikasi" id="status" required>
        <option value="">-- Pilih Status --</option>
        <option value="Disetujui" <?= $data['status_verifikasi'] == 'Disetujui' ? 'selected' : ''; ?>>Disetujui</option>
        <option value="Ditolak" <?= $data['status_verifikasi'] == 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
        <option value="Ditunda" <?= $data['status_verifikasi'] == 'Ditunda' ? 'selected' : ''; ?>>Ditunda</option>
      </select>
    </div>

    <div class="form-group">
      <label for="catatan">Catatan:</label>
      <textarea name="catatan" id="catatan" placeholder="Masukkan catatan verifikasi..."><?= $data['catatan']; ?></textarea>
    </div>

    <div class="btn-group">
      <button type="submit" name="update" value="1">Simpan Perubahan</button>
      <a href="staff_dashboard.php" style="padding:12px 20px; background:#6c757d; color:white; text-decoration:none; border-radius:5px; text-align:center; font-weight:bold;">Batal</a>
    </div>
  </form>
</div>

</body>
</html>
