<?php
session_start();

$conn = mysqli_connect("localhost","root","","kelurahan");
if (!$conn) die("Koneksi gagal");

$pesan = "";

if(isset($_POST['login'])){
    $nik = trim($_POST['nik']);
    $password = trim($_POST['password']);

    if(!empty($nik) && !empty($password)){
        $cek = mysqli_query($conn, "SELECT * FROM users WHERE nik='$nik'");
        $data = mysqli_fetch_assoc($cek);

        if($data && password_verify($password, $data['password'])){
            $_SESSION['nik'] = $data['nik'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['role'] = $data['role'];
            $_SESSION['id_user'] = $data['id'];
            $_SESSION['logged_in'] = true;

            if($data['role'] == 'staff'){
                header("Location: staff_dashboard.php");
            } else {
                header("Location: bansos.php");
            }
            exit;
        } else {
            $pesan = "<div style='color:red; padding:10px; background:#ffe6e6; border-radius:5px;'>❌ NIK atau Password salah</div>";
        }
    } else {
        $pesan = "<div style='color:red; padding:10px; background:#ffe6e6; border-radius:5px;'>❌ Isi semua field</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="style.css">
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
  .form-container h2 { text-align: center; margin-bottom: 20px; }
  .form-container input { width: 100%; padding: 12px; margin-bottom: 12px; border-radius: 8px; border: 1px solid #ccc; }
  .form-container button { width: 100%; padding: 12px; background: #4d8eff; border: none; color: white; border-radius: 8px; font-weight: bold; cursor: pointer; margin-bottom: 10px; }
  .form-container button:hover { background: #3b73db; }
  .btn-lihat {
    display: block;
    width: 100%;
    padding: 12px;
    background: #50c878;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    text-align: center;
    cursor: pointer;
  }
  .btn-lihat:hover { background: #3a9b5c; }
  .form-container p { text-align: center; color: #666; }
  .pesan-error { margin-bottom: 15px; }
</style>
</head>
<body>
<div class="login-wrapper">
  <div class="form-container">
    <h2>Login</h2>
    <?php if($pesan) echo "<div class='pesan-error'>" . $pesan . "</div>"; ?>
    <form method="post" action="">
      <input type="text" name="nik" placeholder="NIK" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="login" value="1">Login</button>
    </form>
    <a href="lihat_bansos.php" class="btn-lihat">Lihat Daftar Bansos</a>
    <p>Belum punya akun? <a href="register.php">Daftar</a></p>
  </div>
</div>
</body>
</html>
