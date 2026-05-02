<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "kelurahan";
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik  = htmlspecialchars($_POST['nik']);
    $nama = htmlspecialchars($_POST['nama']);
    $pass = $_POST['password'];

    if ($nik && $nama && $pass) {

        // cek NIK sudah terdaftar atau belum
        $cek = mysqli_query($conn, "SELECT * FROM users WHERE nik='$nik'");
        if (mysqli_num_rows($cek) > 0) {
            $pesan = "<p style='color:red'>❌ NIK sudah terdaftar</p>";
        } else {
            // hash password
            $password_hash = password_hash($pass, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (nik, nama, password)
                    VALUES ('$nik', '$nama', '$password_hash')";

            if (mysqli_query($conn, $sql)) {
                $pesan = "<p style='color:green'>✅ Registrasi berhasil, silakan login</p>";
            } else {
                $pesan = "<p style='color:red'>Gagal daftar</p>";
            }
        }
    } else {
        $pesan = "<p style='color:red'>Semua field wajib diisi</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Registrasi Warga</title>
<style>
  body {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    background: 
      linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
      url("assets/bg1.png") no-repeat center center fixed;
    background-size: cover;

    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial, sans-serif;
  }

  .form-container {
    background: rgba(255,255,255,0.95);
    padding: 35px;
    border-radius: 14px;
    width: 350px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
  }

  .form-container h2 {
    text-align: center;
    margin-bottom: 20px;
  }

  .form-container input {
    width: 100%;
    padding: 12px;
    margin-bottom: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
  }

  .form-container button {
    width: 100%;
    padding: 12px;
    background: #4d8eff;
    border: none;
    color: white;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
  }

  .form-container button:hover {
    background: #3b73db;
  }

  .form-container p {
    text-align: center;
  }
</style>
</head>
<body>

<div class="login-wrapper">

  <div class="form-container">
    <h2>📝 Registrasi Warga</h2>
    <?= $pesan ?>

    <form method="POST">
      <input type="text" name="nik" placeholder="NIK" maxlength="16" required>
      <input type="text" name="nama" placeholder="Nama Lengkap" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="login.php">Login</a></p>
  </div>

</div>

</body>
</html>
