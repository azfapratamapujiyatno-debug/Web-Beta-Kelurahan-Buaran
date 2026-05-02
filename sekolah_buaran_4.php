<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lokasi SMA Negeri 6</title>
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
  <div class="title">Lokasi SMA Negeri 6</div>
  <div class="user">Admin</div>
</header>

<div class="layout">
  <aside class="sidebar open">
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="sekolah_buaran.php">Sekolah</a></li>
        <li><a href="lokasi.php" class="active">Lokasi</a></li>
        <li><a href="callcenter.php">Call Center</a></li>
      </ul>
    </nav>
  </aside>

  <main class="main">
    <h2>SMA Negeri 6 Kota Tangerang Selatan</h2>

    <div class="map-container">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.4384055516944!2d106.73131677475148!3d-6.337216693652451!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ef9b52cbc1d9%3A0x481b7bbb8c6626dc!2sSMAN%206%20TANGERANG%20SELATAN!5e0!3m2!1sid!2sid!4v1766927222765!5m2!1sid!2sid"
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
