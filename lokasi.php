<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lokasi Kelurahan</title>
  <link rel="stylesheet" href="style.css">

  <style>
    .map-container {
      width: 100%;
      height: 90vh;
      border-radius: 15px;
      overflow: hidden;
      margin-top: 20px;
    }


    .sidebar a {
      color: inherit;
      text-decoration: none;
      display: block;
      padding: 10px 15px;
    }

    .sidebar .active {
      background: #4d8eff;
      color: #fff;
      border-radius: 8px;
    }
  </style>
</head>
<body>

<header class="topbar">
  <div class="title">Lokasi Kelurahan</div>
  <div class="user">Admin</div>
</header>

<div class="layout">
  <aside class="sidebar open">
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li class="active"><a href="lokasi.php">Lokasi</a></li>
        <li><a href="callcenter.php">Call center</a></li>
      </ul>
    </nav>
  </aside>

  <main class="main">
    <h2>Peta Kelurahan Buaran</h2>

    <div class="map-container">
      <!-- GOOGLE MAPS MU SUDAH DIPASANG DI SINI -->
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.4156809405854!2d106.68842417475155!3d-6.340172493649572!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e50927806d6d%3A0x40d5aa8daec839d!2sKantor%20Kelurahan%20Buaran!5e0!3m2!1sid!2sid!4v1764930084055!5m2!1sid!2sid"
        width="100%" 
        height="100%" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>

  </main>
</div>

<footer class="footer">© <?= date('Y') ?> Kelurahan Dashboard</footer>

</body>
</html>
