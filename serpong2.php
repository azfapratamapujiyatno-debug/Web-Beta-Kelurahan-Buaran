<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lokasi Puskesmas Serpong 2</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .map-container {
      width: 100%;
      height: 90vh;
      border-radius: 15px;
      overflow: hidden;
      margin-top: 20px;
    }
  </style>
</head>

<body>

<header class="topbar">
  <div class="title">Lokasi Puskesmas Serpong 2</div>
  <div class="user">Admin</div>
</header>

<div class="layout">
  <aside class="sidebar open">
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="puskesmas.php">Puskesmas</a></li>
        <li><a href="lokasi.php" class="active">Lokasi</a></li>
        <li><a href="callcenter.php">Call Center</a></li>
      </ul>
    </nav>
  </aside>

  <main class="main">
    <h2>Puskesmas Serpong 2</h2>

    <div class="map-container">
      <iframe
        src="https://www.google.com/maps?q=Puskesmas+Serpong+2&output=embed"
        width="100%"
        height="100%"
        style="border:0;"
        allowfullscreen=""
        loading="lazy">
      </iframe>
    </div>

  </main>
</div>

<footer class="footer">© <?= date('Y') ?> Kelurahan Dashboard</footer>

</body>
</html>
