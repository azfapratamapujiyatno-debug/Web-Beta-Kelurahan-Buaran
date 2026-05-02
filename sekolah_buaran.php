<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Sekolah</title>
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
      border-top: 4px solid #2ecc71;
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
      background: #2ecc71;
      color: white;
      padding: 10px 15px;
      border-radius: 7px;
      text-decoration: none;
      font-weight: 600;
      margin-top: 10px;
    }

    .btn:hover {
      background: #27ae60;
    }
  </style>
</head>

<body>

<header class="topbar">
  <div class="title">Daftar Sekolah Negri Buaran</div>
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
    <h2>Daftar Sekolah Negri Buaran</h2>

    <div class="cards">

      <div class="card">
        <div class="card-body">
          <h3>UPTD SD Negeri Buaran 01</h3>
          <p>Jl. Buaran–BSD RT 004 RW 001, Kel. Buaran, Kec. Serpong, Kota Tangerang Selatan.</p>
          <p>Jam Operasional: 07.00 - 13.00</p>
          <a href="sekolah_buaran_1.php" class="btn">
            Lihat Detail
          </a>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <h3>UPTD SD Negeri Buaran 02</h3>
          <p>Jl. Kp. Jati, Kel. Buaran, Kec. Serpong, Kota Tangerang Selatan.</p>
          <p>Jam Operasional: 07.00 - 13.00</p>
          <a href="sekolah_buaran_2.php" class="btn">
            Lihat Detail
          </a>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <h3>SMP Negeri 24 Tangerang Selatan</h3>
          <p>Jl. H. Hasan, Kel. Sawah Lama, Kec. Ciputat, Kota Tangerang Selatan.</p>
          <p>Jam Operasional: 06.30 - 14.30</p>
          <a href="sekolah_buaran_3.php" class="btn">
            Lihat Detail
          </a>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <h3>SMA Negeri 6 Kota Tangerang Selatan</h3>
          <p>Komplek Pamulang Barat I, Kel. Pamulang Barat, Kec. Pamulang, Kota Tangerang Selatan.</p>
          <p>Jam Operasional: 06.30 - 15.00</p>
          <a href="sekolah_buaran_4.php" class="btn">
            Lihat Detail
          </a>
        </div>
      </div>

    </div>

  </main>
</div>

</body>
</html>
