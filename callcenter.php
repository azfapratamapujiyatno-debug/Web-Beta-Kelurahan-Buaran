<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Call Center Kelurahan</title>
  <link rel="stylesheet" href="style.css">

  <style>
    .cc-container {
      margin-top: 20px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }

    .cc-card {
      background: #fff;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .cc-card h3 {
      margin: 0 0 10px;
    }

    .cc-card p {
      margin: 5px 0;
    }

    .cc-card a {
      display: inline-block;
      margin-top: 10px;
      padding: 8px 15px;
      background: #4d8eff;
      color: #fff;
      border-radius: 8px;
      text-decoration: none;
    }
  </style>
</head>
<body>

<header class="topbar">
  <div class="title">Call Center Kelurahan</div>
  <div class="user">Admin</div>
</header>

<div class="layout">
  <aside class="sidebar open">
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="lokasi.php">Lokasi</a></li>
        <li class="active"><a href="callcenter.php">Call center</a></li>
      </ul>
    </nav>
  </aside>

  <main class="main">
    <h2>Informasi Call Center Kelurahan Buaran</h2>

    <div class="cc-container">

      <!-- Card 1 -->
      <div class="cc-card">
        <h3>Kantor Kelurahan Buaran</h3>
        <p><strong>Telp:</strong> 021-555-1234</p>
        <p><strong>WhatsApp:</strong> +62 812 3456 7890</p>
        <p><strong>Email:</strong> kelurahanbuaran@tangerangselatan.go.id</p>
        <a href="https://wa.me/6281234567890" target="_blank">Chat via WhatsApp</a>
      </div>

      <!-- Card 2 -->
      <div class="cc-card">
        <h3>Call Center Kecamatan</h3>
        <p><strong>Telp:</strong> 021-777-8888</p>
        <p><strong>WhatsApp:</strong> +62 811 2233 4455</p>
        <a href="https://wa.me/6281122334455" target="_blank">Hubungi Sekarang</a>
      </div>

      <!-- Card 3 -->
      <div class="cc-card">
        <h3>Layanan Darurat</h3>
        <p><strong>Polisi:</strong> 110</p>
        <p><strong>Ambulans:</strong> 119</p>
        <p><strong>Damkar:</strong> 113</p>
      </div>

    </div>
  </main>
</div>

<footer class="footer">© <?= date('Y') ?> Kelurahan Dashboard</footer>

</body>
</html>
