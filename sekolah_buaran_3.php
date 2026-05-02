<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lokasi SMP Negeri 24</title>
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
  <div class="title">Lokasi SMP Negeri 24</div>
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
    <h2>SMP Negeri 24 Tangerang Selatan</h2>

    <div class="map-container">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.7151754091083!2d106.7403745747512!3d-6.301106293688016!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f1c221580359%3A0x1fb45f5ee89843b8!2sSMP%20Negeri%2024%20Tangerang%20Selatan!5e0!3m2!1sid!2sid!4v1766921966183!5m2!1sid!2sid"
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
