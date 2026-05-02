<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Puskesmas</title>
  <link rel="stylesheet" href="style.css">

  <style>
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 25px;
      margin-top: 25px;
    }

    .card {
      background: white;
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      border-top: 4px solid #4d8eff;
      transition: 0.3s;
    }

    .card:hover {
      transform: translateY(-7px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .card-body {
      padding: 18px;
    }

    .card-body h3 {
      margin: 0 0 10px;
    }

    .btn {
      display: inline-block;
      background: #4d8eff;
      color: white;
      padding: 10px 15px;
      border-radius: 7px;
      text-decoration: none;
      font-weight: 600;
      margin-top: 10px;
    }

    .btn:hover {
      background: #3c72d6;
    }
  </style>
</head>

<body>

<header class="topbar">
  <div class="title">Daftar Puskesmas</div>
  <div class="user">Admin</div>
</header>

<div class="layout">
  <aside class="sidebar open">
    <nav>
      <ul>
        <li class="active"><a href="index.php">Home</a></li>
        <li><a href="lokasi.php">Lokasi</a></li>
        <li><a href="callcenter.php">Call Center</a></li>
      </ul>
    </nav>
  </aside>

  <main class="main">
    <h2>Daftar Puskesmas & Klinik</h2>

    <div class="cards">

      
      <div class="card">
        <div class="card-body">
          <h3>Puskesmas Serpong 1</h3>
          <p>Jam Operasional: 08.00 - 16.00</p>
          <a href="serpong1.php" class="btn">
            Lihat Lokasi
          </a>
        </div>
      </div>

    
      <div class="card">
        <div class="card-body">
          <h3>Puskesmas Serpong 2</h3>
          <p>Jam Operasional: 08.00 - 16.00</p>
          <a href="serpong2.php" class="btn">
            Lihat Lokasi
          </a>
        </div>
      </div>
    </div>
  </main>
</div>

</body>

</html>


