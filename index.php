<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "kelurahan";
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = "SELECT id, nama, deskripsi FROM data_kelurahan ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Kelurahan</title>
  <link rel="stylesheet" href="style.css">
  
  <style>
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 25px;
      margin-top: 20px;
    }

    .card {
      background: white;
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s, box-shadow 0.3s;
      border-top: 4px solid #667eea;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
    }

    .card-image {
      width: 100%;
      height: 200px;
      background-size: cover;
      background-position: center;
      position: relative;
    }

    .card-image::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    }

    .card-body {
      padding: 20px;
    }

    .card-body h3 {
      margin: 0 0 10px 0;
      color: #333;
      font-size: 20px;
      font-weight: 700;
    }

    .card-body p {
      margin: 0 0 15px 0;
      color: #666;
      font-size: 14px;
      line-height: 1.5;
      min-height: 40px;
    }

    .card-actions {
      display: flex;
      gap: 10px;
    }

    .btn {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
      transition: transform 0.2s, box-shadow 0.2s;
      display: inline-block;
      flex: 1;
      text-align: center;
    }

    .btn:hover {
      transform: scale(1.05);
      box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .empty {
      grid-column: 1 / -1;
      text-align: center;
      padding: 60px 20px;
      color: #999;
      font-size: 16px;
    }

    .empty code {
      background: #f0f0f0;
      padding: 3px 8px;
      border-radius: 4px;
      font-family: monospace;
    }
  </style>
</head>

<body>
  
  <header class="topbar">
    <div class="title">🏠 Dashboard Kelurahan</div>
    <div class="user">Admin</div>
  </header>

 
  <div class="layout">

    <div class="sidebar-trigger"></div>

    <aside class="sidebar">  
      <nav>
        <ul>
          <li class="active">🏠 Home</li>
          <li><a href="lokasi.php">📍 Lokasi</a></li>
          <li><a href="callcenter.php">📞 Call Center</a></li>
        </ul>
      </nav>
    </aside>

    <main class="main">
      <section class="cards">

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
          <?php while($row = mysqli_fetch_assoc($result)): ?>

            <?php
              
              $img = 'upload/sekolah.png';
              $link = '#';

              if (stripos($row['nama'], 'puskesmas') !== false) {
                  $img = 'upload/puskes.png';
                  $link = 'puskesmas.php';
              }
              elseif (stripos($row['nama'], 'sekolah negeri buaran') !== false) {
                  $img = 'upload/sekolah.png';
                  $link = 'sekolah_buaran.php';
              }
              elseif (stripos($row['nama'], 'kelurahan buaran') !== false) {
                  $img = 'upload/kelurahan.png';
                  $link = 'kelurahan_buaran.php';
              }
            ?>

            <article class="card">
              <div class="card-image" style="background-image: url('<?= $img ?>');"></div>

              <div class="card-body">
                <h3> <?= htmlspecialchars($row['nama']) ?></h3>
                <p><?= htmlspecialchars($row['deskripsi']) ?: 'Tidak ada deskripsi.' ?></p>

                <div class="card-actions">
                  <a href="<?= $link ?>" class="btn"> Lihat </a>
                </div>
              </div>
            </article>

          <?php endwhile; ?>

        <?php else: ?>
          <p class="empty">😴 Belum ada data. Masukkan record ke tabel <code>data_kelurahan</code>.</p>
        <?php endif; ?>

      </section>
    </main>

  </div>

  <footer class="footer">© <?= date('Y') ?> Kelurahan Dashboard</footer>

<script>
  const trigger = document.querySelector('.sidebar-trigger');
  const sidebar = document.querySelector('.sidebar');
  const main = document.querySelector('.main');

  trigger.addEventListener('mouseenter', () => {
    sidebar.classList.add('open');
  });

  sidebar.addEventListener('mouseenter', () => {
    sidebar.classList.add('open');
  });

  main.addEventListener('click', () => {
    sidebar.classList.remove('open');
  });
</script>

</body>
</html>
