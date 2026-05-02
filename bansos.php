<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

if (isset($_SESSION['role']) && $_SESSION['role'] === 'staff') {
    header("Location: staff_dashboard.php");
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

$pesan = '';
$success = false;
$error = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik = htmlspecialchars($_POST['nik'] ?? '');
    $nama = htmlspecialchars($_POST['nama'] ?? '');
    $penghasilan_bulanan = htmlspecialchars($_POST['penghasilan_bulanan'] ?? '');
    $jumlah_tanggungan = htmlspecialchars($_POST['jumlah_tanggungan'] ?? '');
    $status_rumah = htmlspecialchars($_POST['status_rumah'] ?? '');
    $alamat = htmlspecialchars($_POST['alamat'] ?? '');
    $rt = htmlspecialchars($_POST['rt'] ?? '');
    $rw = htmlspecialchars($_POST['rw'] ?? '');
    $no_hp = htmlspecialchars($_POST['no_hp'] ?? '');

    if ($nik && $nama && $penghasilan_bulanan && $jumlah_tanggungan && $status_rumah && $alamat && $rt && $rw && $no_hp) {
        $check_nik = "SELECT id FROM bansos WHERE nik = '$nik'";
        $result_check = mysqli_query($conn, $check_nik);
        
        if (mysqli_num_rows($result_check) > 0) {
            $error = true;
            $pesan = 'NIK sudah terdaftar sebelumnya!';
        } else {
            $sql_insert = "INSERT INTO bansos (nik, nama, penghasilan_bulanan, jumlah_tanggungan, status_rumah, alamat, rt, rw, no_hp, status_verifikasi, created_at, updated_at) VALUES ('$nik', '$nama', '$penghasilan_bulanan', '$jumlah_tanggungan', '$status_rumah', '$alamat', '$rt', '$rw', '$no_hp', 'pending', NOW(), NOW())";
            if (mysqli_query($conn, $sql_insert)) {
                $success = true;
                $pesan = 'Data berhasil ditambahkan!';
            } else {
                $error = true;
                $pesan = 'Error: ' . mysqli_error($conn);
            }
        }
    } else {
        $error = true;
        $pesan = 'Semua field harus diisi!';
    }
}

$sql = "SELECT id, nik, nama, penghasilan_bulanan, jumlah_tanggungan, status_rumah, alamat, rt, rw, no_hp, status_verifikasi, created_at FROM bansos ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Bansos</title>
  <link rel="stylesheet" href="style.css">
  <style>
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    table, th, td {
      border: 1px solid #ddd;
    }
    th, td {
      padding: 10px;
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
    .form-group input, .form-group select {
      width: 100%;
      padding: 12px;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      box-sizing: border-box;
      font-size: 14px;
      transition: border-color 0.3s;
    }
    .form-group input:focus, .form-group select:focus {
      outline: none;
      border-color: #2196F3;
      box-shadow: 0 0 5px rgba(33, 150, 243, 0.3);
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
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    .form-container {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      padding: 25px;
      border-radius: 12px;
      margin-bottom: 30px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    .form-container h3 {
      color: #333;
      margin-bottom: 20px;
      font-size: 20px;
    }
    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 20px;
    }
    .logout-btn {
      background: #f44336;
      color: white;
      padding: 8px 16px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      text-decoration: none;
      display: inline-block;
    }
    .logout-btn:hover {
      background: #d32f2f;
    }
    .btn-lihat-daftar {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 15px 30px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 16px;
      font-weight: bold;
      display: inline-block;
      transition: transform 0.2s, box-shadow 0.2s;
      margin-top: 20px;
    }
    .btn-lihat-daftar:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    .success-modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
      z-index: 1000;
      animation: fadeIn 0.3s ease-in-out;
    }
    .success-modal.show {
      display: flex;
    }
    .success-modal-content {
      background: white;
      border-radius: 20px;
      padding: 60px 40px;
      text-align: center;
      box-shadow: 0 10px 50px rgba(0, 0, 0, 0.3);
      animation: slideUp 0.5s ease-in-out;
    }
    .checkmark {
      width: 100px;
      height: 100px;
      margin: 0 auto 30px;
      border-radius: 50%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      animation: scaleIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .checkmark svg {
      width: 60px;
      height: 60px;
      stroke: white;
      stroke-width: 3;
      fill: none;
      stroke-linecap: round;
      stroke-linejoin: round;
    }
    .checkmark svg polyline {
      animation: checkmark 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
      stroke-dasharray: 60;
      stroke-dashoffset: 60;
    }
    .success-modal-content h2 {
      color: #333;
      font-size: 28px;
      margin: 0 0 15px 0;
      font-weight: bold;
    }
    .success-modal-content p {
      color: #666;
      font-size: 16px;
      margin: 0 0 30px 0;
    }
    .success-modal-btn {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 12px 40px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .success-modal-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    .error-modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
      z-index: 1000;
      animation: fadeIn 0.3s ease-in-out;
    }
    .error-modal.show {
      display: flex;
    }
    .error-modal-content {
      background: white;
      border-radius: 20px;
      padding: 60px 40px;
      text-align: center;
      box-shadow: 0 10px 50px rgba(0, 0, 0, 0.3);
      animation: slideUp 0.5s ease-in-out;
    }
    .errormark {
      width: 100px;
      height: 100px;
      margin: 0 auto 30px;
      border-radius: 50%;
      background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      animation: scaleIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .errormark svg {
      width: 60px;
      height: 60px;
      stroke: white;
      stroke-width: 4;
      fill: none;
      stroke-linecap: round;
      stroke-linejoin: round;
    }
    .errormark svg line {
      animation: xMark 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }
    .error-modal-content h2 {
      color: #333;
      font-size: 28px;
      margin: 0 0 15px 0;
      font-weight: bold;
    }
    .error-modal-content p {
      color: #666;
      font-size: 16px;
      margin: 0 0 30px 0;
    }
    .error-modal-btn {
      background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
      color: white;
      padding: 12px 40px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .error-modal-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(244, 67, 54, 0.4);
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    @keyframes scaleIn {
      from {
        opacity: 0;
        transform: scale(0.5);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }
    @keyframes checkmark {
      to {
        stroke-dashoffset: 0;
      }
    }
    @keyframes xMark {
      to {
        stroke-dashoffset: 0;
      }
    }
  </style>
</head>
<body>

<div id="successModal" class="success-modal <?= $success ? 'show' : '' ?>">
  <div class="success-modal-content">
    <div class="checkmark">
      <svg viewBox="0 0 52 52">
        <polyline points="6,26 26,45 46,7"></polyline>
      </svg>
    </div>
    <h2>✅ Berhasil!</h2>
    <p>Data telah ditambahkan</p>
    <button class="success-modal-btn" onclick="closeModal()">Lanjutkan</button>
  </div>
</div>

<div id="errorModal" class="error-modal <?= $error ? 'show' : '' ?>">
  <div class="error-modal-content">
    <div class="errormark">
      <svg viewBox="0 0 52 52">
        <line x1="13" y1="13" x2="39" y2="39"></line>
        <line x1="39" y1="13" x2="13" y2="39"></line>
      </svg>
    </div>
    <h2>❌ Gagal!</h2>
    <p id="errorMessage"><?= $pesan ?></p>
    <button class="error-modal-btn" onclick="closeErrorModal()">Tutup</button>
  </div>
</div>

<header class="topbar">
  <div class="title">Daftar Penerima Bansos</div>
  <div class="user">
    Halo, <?= htmlspecialchars($_SESSION['nama']) ?>
    <a href="logout.php" class="logout-btn">🚪 Logout</a>
  </div>
</header>

<div class="layout">
  <aside class="sidebar open">
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
      </ul>
    </nav>
  </aside>

  <main class="main">
    <div class="form-container">
      <h3>✨ Tambah Data Diri Anda</h3>
      <form method="POST" id="bansos-form">
        <div class="form-group">
          <label>NIK</label>
          <input type="text" name="nik" required>
        </div>
        <div class="form-group">
          <label>Nama</label>
          <input type="text" name="nama" required>
        </div>
        <div class="form-group">
          <label>Penghasilan Bulanan</label>
          <input type="number" name="penghasilan_bulanan" required>
        </div>
        <div class="form-group">
          <label>Jumlah Tanggungan</label>
          <input type="number" name="jumlah_tanggungan" required>
        </div>
        <div class="form-group">
          <label>Status Rumah</label>
          <select name="status_rumah" required>
            <option value="">-- Pilih Status --</option>
            <option value="Milik Sendiri">Milik Sendiri</option>
            <option value="Kontrak">Kontrak</option>
            <option value="Menumpang">Menumpang</option>
          </select>
        </div>
        <div class="form-group">
          <label>Alamat</label>
          <input type="text" name="alamat" required>
        </div>
        <div class="form-group">
          <label>RT</label>
          <input type="text" name="rt" required>
        </div>
        <div class="form-group">
          <label>RW</label>
          <input type="text" name="rw" required>
        </div>
        <div class="form-group">
          <label>No. HP</label>
          <input type="text" name="no_hp" required>
        </div>
        <button type="submit" class="btn-submit">✅ Daftar Bansos</button>
      </form>
    </div>

    <div style="text-align: center;">
      <a href="lihat_bansos.php" class="btn-lihat-daftar">📋 Lihat Daftar Pendaftar Bansos</a>
    </div>
  </main>
</div>

<footer class="footer">© <?= date('Y') ?> Kelurahan Dashboard</footer>

<script>
function closeModal() {
  const modal = document.getElementById('successModal');
  modal.classList.remove('show');
  document.getElementById('bansos-form').reset();
}

function closeErrorModal() {
  const modal = document.getElementById('errorModal');
  modal.classList.remove('show');
}

window.addEventListener('load', function() {
  const successModal = document.getElementById('successModal');
  if (successModal.classList.contains('show')) {
    setTimeout(closeModal, 3000);
  }
});
</script>

</body>
</html>
