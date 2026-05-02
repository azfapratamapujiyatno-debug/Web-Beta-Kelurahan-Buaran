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

$sql = "SELECT id, nik, nama, penghasilan_bulanan, jumlah_tanggungan, status_rumah, alamat, rt, rw, no_hp, status_verifikasi, created_at FROM bansos ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Staff Dashboard - Verifikasi Bansos</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      margin: 0;
      padding: 0;
      background: 
        linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
        url("assets/bg1.png") no-repeat center center fixed;
      background-size: cover;
      font-family: Arial, sans-serif;
    }
    .topbar {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    .topbar .title {
      font-size: 24px;
      font-weight: bold;
    }
    .topbar .user {
      display: flex;
      gap: 15px;
      align-items: center;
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
    .main-container {
      max-width: 1200px;
      margin: 30px auto;
      padding: 0 20px;
    }
    .table-wrapper {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 15px;
      text-align: left;
      font-weight: bold;
    }
    td {
      padding: 12px 15px;
      border-bottom: 1px solid #f0f0f0;
    }
    tr:hover {
      background: #f9f9f9;
    }
    .status-badge {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: bold;
      text-transform: capitalize;
    }
    .status-pending {
      background-color: #fff3cd;
      color: #856404;
    }
    .status-disetujui {
      background-color: #d4edda;
      color: #155724;
    }
    .status-ditolak {
      background-color: #f8d7da;
      color: #721c24;
    }
    .btn-verifikasi {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 8px 16px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      text-decoration: none;
      display: inline-block;
      transition: transform 0.2s;
    }
    .btn-verifikasi:hover {
      transform: scale(1.05);
    }
    .btn-verifikasi:disabled {
      background: #ccc;
      cursor: not-allowed;
      transform: scale(1);
    }
    .empty-state {
      text-align: center;
      padding: 40px;
      color: #999;
    }
    footer {
      text-align: center;
      padding: 20px;
      color: #666;
      margin-top: 40px;
    }
  </style>
</head>
<body>

<div class="topbar">
  <div class="title">📊 Staff Dashboard - Verifikasi Bansos</div>
  <div class="user">
    Halo, <?= htmlspecialchars($_SESSION['nama']) ?>
    <a href="logout.php" class="logout-btn">🚪 Logout</a>
  </div>
</div>

<div class="main-container">
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>NIK</th>
          <th>Nama</th>
          <th>Penghasilan Bulanan</th>
          <th>Jumlah Tanggungan</th>
          <th>Status Rumah</th>
          <th>Status Verifikasi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $status_class = 'status-' . strtolower(str_replace(' ', '', $row['status_verifikasi']));
                $is_pending = $row['status_verifikasi'] === 'pending';
                ?>
                <tr>
                  <td><?= htmlspecialchars($row['nik']) ?></td>
                  <td><?= htmlspecialchars($row['nama']) ?></td>
                  <td>Rp <?= number_format($row['penghasilan_bulanan'], 0, ',', '.') ?></td>
                  <td><?= $row['jumlah_tanggungan'] ?> orang</td>
                  <td><?= htmlspecialchars($row['status_rumah']) ?></td>
                  <td>
                    <span class="status-badge <?= $status_class ?>">
                      <?= htmlspecialchars($row['status_verifikasi']) ?>
                    </span>
                  </td>
                  <td>
                    <?php if ($is_pending) { ?>
                      <a href="cek_kelayakan.php?id=<?= $row['id'] ?>" class="btn-verifikasi">Cek Kelayakan</a>
                    <?php } else { ?>
                      <button class="btn-verifikasi" disabled>Sudah Diverifikasi</button>
                    <?php } ?>
                  </td>
                </tr>
                <?php
            }
        } else {
            ?>
            <tr>
              <td colspan="7" class="empty-state">
                <p>Tidak ada data pendaftar</p>
              </td>
            </tr>
            <?php
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

<footer>© <?= date('Y') ?> Kelurahan Dashboard</footer>

</body>
</html>
