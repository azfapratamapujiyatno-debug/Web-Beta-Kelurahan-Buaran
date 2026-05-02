<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lokasi Puskesmas Serpong 1</title>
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
  <div class="title">Lokasi Puskesmas Serpong 1</div>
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
    <h2>Puskesmas Serpong 1</h2>

    <div class="map-container">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.5533772667704!2d106.65899227732953!3d-6.322241177338552!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e4c2d908a82b%3A0xee335c40f5db984!2sUPT%20Puskesmas%20Serpong%201!5e0!3m2!1sid!2sid!4v1765021268856!5m2!1sid!2sid"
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
