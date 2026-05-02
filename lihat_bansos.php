<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "kelurahan";
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = "SELECT id, nik, nama, penghasilan_bulanan, jumlah_tanggungan, status_rumah, alamat, rt, rw, no_hp, status_verifikasi, catatan, created_at FROM bansos ORDER BY id DESC";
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
    .notification-badge {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: bold;
      text-transform: capitalize;
      cursor: pointer;
      transition: transform 0.2s;
    }
    .notification-badge:hover {
      transform: scale(1.05);
    }
    .badge-pending {
      background-color: #fff3cd;
      color: #856404;
    }
    .badge-disetujui {
      background-color: #d4edda;
      color: #155724;
    }
    .badge-ditolak {
      background-color: #f8d7da;
      color: #721c24;
    }
    .modal-notifikasi {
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
    .modal-notifikasi.show {
      display: flex;
    }
    .modal-notifikasi-content {
      background: white;
      border-radius: 20px;
      padding: 40px;
      text-align: center;
      box-shadow: 0 10px 50px rgba(0, 0, 0, 0.3);
      animation: slideUp 0.5s ease-in-out;
      max-width: 500px;
    }
    .modal-icon {
      width: 80px;
      height: 80px;
      margin: 0 auto 20px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 40px;
    }
    .modal-icon.disetujui {
      background: #d4edda;
    }
    .modal-icon.ditolak {
      background: #f8d7da;
    }
    .modal-notifikasi-content h2 {
      color: #333;
      font-size: 24px;
      margin: 0 0 15px 0;
      font-weight: bold;
    }
    .modal-notifikasi-content .status-text {
      font-size: 14px;
      color: #666;
      margin-bottom: 20px;
    }
    .modal-notifikasi-content .catatan-box {
      background: #f9f9f9;
      padding: 15px;
      border-radius: 8px;
      text-align: left;
      margin-bottom: 20px;
      border-left: 4px solid #667eea;
    }
    .modal-notifikasi-content .catatan-box strong {
      display: block;
      margin-bottom: 8px;
      color: #333;
    }
    .modal-notifikasi-content .catatan-box p {
      margin: 0;
      color: #666;
      font-size: 13px;
      line-height: 1.5;
    }
    .modal-btn-close {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 12px 40px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      font-size: 14px;
      transition: transform 0.2s;
    }
    .modal-btn-close:hover {
      transform: translateY(-2px);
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
      transition: all 0.3s ease;
    }
    .logout-btn:hover {
      background: #d32f2f;
      transform: translateY(-2px);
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
    .data-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 20px;
      margin-top: 25px;
    }
    .data-card {
      background: linear-gradient(135deg, #ffffff 0%, #f8f9ff 100%);
      border-radius: 16px;
      padding: 24px;
      box-shadow: 0 8px 24px rgba(102, 126, 234, 0.15);
      border: 2px solid #e8ecff;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative;
      overflow: hidden;
    }
    .data-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
      background-size: 200% 100%;
    }
    .data-card:hover {
      transform: translateY(-12px) scale(1.02);
      box-shadow: 0 16px 40px rgba(102, 126, 234, 0.25);
      border-color: #667eea;
    }
    .data-card h4 {
      margin: 0 0 18px 0;
      color: #1a1f3a;
      font-size: 20px;
      font-weight: 800;
      letter-spacing: -0.5px;
    }
    .data-info {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 0;
      border-bottom: 1px solid #e8ecff;
      font-size: 13px;
    }
    .data-info:last-child {
      border-bottom: none;
    }
    .data-label {
      color: #667eea;
      font-weight: 700;
      letter-spacing: 0.3px;
    }
    .data-value {
      color: #2d3561;
      font-weight: 600;
    }
    .empty-state {
      grid-column: 1 / -1;
      text-align: center;
      padding: 60px 20px;
      color: #999;
      font-size: 16px;
    }
  </style>
</head>
<body>

<div id="notifikasiModal" class="modal-notifikasi">
  <div class="modal-notifikasi-content">
    <div id="modalIcon" class="modal-icon"></div>
    <h2 id="modalJudul">Status Verifikasi</h2>
    <p class="status-text" id="modalStatus"></p>
    <div id="modalCatatan" class="catatan-box" style="display: none;">
      <strong>Catatan:</strong>
      <p id="catatanText"></p>
    </div>
    <button class="modal-btn-close" onclick="closeNotifikasiModal()">Tutup</button>
  </div>
</div>

<header class="topbar">
  <div class="title">Daftar Penerima Bansos</div>
  <div class="user">
    <?php if (isset($_SESSION['logged_in'])) { ?>
      Halo, <?= htmlspecialchars($_SESSION['nama']) ?>
      <a href="logout.php" class="logout-btn">🚪 Logout</a>
    <?php } else { ?>
      <a href="login.php" class="logout-btn" style="background: #4caf50;">🔑 Login</a>
    <?php } ?>
  </div>
</header>

<div class="layout">
  <aside class="sidebar open">
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <?php if (isset($_SESSION['logged_in'])) { ?>
          <li><a href="bansos.php">Daftar Bansos</a></li>
        <?php } ?>
      </ul>
    </nav>
  </aside>

  <main class="main">
    <h2>📋 Daftar Pendaftar Bansos</h2>

    <div class="data-container">
      <?php
      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              $status = $row['status_verifikasi'];
              $badge_class = 'badge-' . $status;
              $badge_text = ucfirst(str_replace('_', ' ', $status));
              $data_json = json_encode([
                  'status' => $status,
                  'catatan' => $row['catatan'],
                  'nama' => $row['nama']
              ]);
              ?>
              <div class="data-card">
                <h4><?= htmlspecialchars($row['nama']) ?></h4>
                <div class="data-info">
                  <span class="data-label">NIK</span>
                  <span class="data-value"><?= htmlspecialchars($row['nik']) ?></span>
                </div>
                <div class="data-info">
                  <span class="data-label">Penghasilan Bulanan</span>
                  <span class="data-value">Rp <?= number_format($row['penghasilan_bulanan'], 0, ',', '.') ?></span>
                </div>
                <div class="data-info">
                  <span class="data-label">Jumlah Tanggungan</span>
                  <span class="data-value"><?= $row['jumlah_tanggungan'] ?> orang</span>
                </div>
                <div class="data-info">
                  <span class="data-label">Status Rumah</span>
                  <span class="data-value"><?= htmlspecialchars($row['status_rumah']) ?></span>
                </div>
                <div class="data-info">
                  <span class="data-label">Alamat</span>
                  <span class="data-value"><?= htmlspecialchars($row['alamat']) ?>, RT <?= $row['rt'] ?> RW <?= $row['rw'] ?></span>
                </div>
                <div class="data-info">
                  <span class="data-label">Status Verifikasi</span>
                  <span class="notification-badge <?= $badge_class ?>" onclick="showNotifikasi(<?= htmlspecialchars($data_json, ENT_QUOTES, 'UTF-8') ?>)" style="cursor: pointer;">
                    <?= $badge_text ?>
                  </span>
                </div>
              </div>
              <?php
          }
      } else {
          ?>
          <div class="empty-state">
            <p>Tidak ada data pendaftar</p>
          </div>
          <?php
      }
      ?>
    </div>
  </main>
</div>

<footer class="footer">© <?= date('Y') ?> Kelurahan Dashboard</footer>

<script>
function showNotifikasi(data) {
  const modal = document.getElementById('notifikasiModal');
  const modalIcon = document.getElementById('modalIcon');
  const modalJudul = document.getElementById('modalJudul');
  const modalStatus = document.getElementById('modalStatus');
  const modalCatatan = document.getElementById('modalCatatan');
  const catatanText = document.getElementById('catatanText');

  if (data.status === 'disetujui') {
    modalIcon.className = 'modal-icon disetujui';
    modalIcon.textContent = '✅';
    modalJudul.textContent = 'Pengajuan Disetujui!';
    modalStatus.textContent = `Selamat! Pengajuan Bansos untuk ${data.nama} telah DISETUJUI oleh pihak kelurahan.`;
  } else if (data.status === 'ditolak') {
    modalIcon.className = 'modal-icon ditolak';
    modalIcon.textContent = '❌';
    modalJudul.textContent = 'Pengajuan Ditolak';
    modalStatus.textContent = `Pengajuan Bansos untuk ${data.nama} telah DITOLAK oleh pihak kelurahan.`;
  } else {
    modalIcon.className = 'modal-icon';
    modalIcon.textContent = '⏳';
    modalJudul.textContent = 'Menunggu Verifikasi';
    modalStatus.textContent = `Pengajuan Bansos untuk ${data.nama} masih dalam proses verifikasi.`;
  }

  if (data.catatan && data.catatan.trim() !== '') {
    catatanText.textContent = data.catatan;
    modalCatatan.style.display = 'block';
  } else {
    modalCatatan.style.display = 'none';
  }

  modal.classList.add('show');
}

function closeNotifikasiModal() {
  const modal = document.getElementById('notifikasiModal');
  modal.classList.remove('show');
}

document.getElementById('notifikasiModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeNotifikasiModal();
  }
});
</script>

</body>
</html>

<?php mysqli_close($conn); ?>
