<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kelurahan Buaran</title>
  <link rel="stylesheet" href="style.css">

  <style>
    .container {
      margin-top: 30px;
    }
    .menu-box {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }
    .menu-card {
      width: 300px;
      background: white;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .menu-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(77, 142, 255, 0.2);
    }
    .menu-card h3 {
      margin: 0 0 10px;
    }
    .menu-card a {
      display: inline-block;
      margin-top: 10px;
      padding: 8px 15px;
      background: #4d8eff;
      color: #fff;
      border-radius: 8px;
      text-decoration: none;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .menu-card a:hover {
      transform: scale(1.05);
      box-shadow: 0 5px 15px rgba(77, 142, 255, 0.4);
    }
  </style>
</head>
<body>

<header class="topbar">
  <div class="title">Kelurahan Buaran</div>
  <div class="user">Admin</div>
</header>

<div class="layout">
  <aside class="sidebar open">
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="lokasi.php">Lokasi</a></li>
        <li><a href="callcenter.php">Call center</a></li>
      </ul>
    </nav>
  </aside>

  <main class="main">
    <h2>Menu Informasi Kelurahan Buaran</h2>

    <div class="menu-box">

      <!-- Struktur Organisasi -->
      <div class="menu-card">
        <h3>Struktur Organisasi</h3>
        <p>Lihat bagan struktur organisasi Kelurahan Buaran.</p>
        <a href="struktur_organisasi.php">Lihat</a>
      </div>

      <!-- Bansos -->
      <div class="menu-card">
        <h3>Daftar Penerima Bansos</h3>
        <p>Daftar warga dan fitur untuk cek apakah memenuhi kriteria bansos.</p>
        <a href="bansos.php">Lihat</a>
      </div>

    </div>
  </main>
</div>

<footer class="footer">© <?= date('Y') ?> Kelurahan Dashboard</footer>

</body>
</html>
