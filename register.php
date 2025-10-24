<?php
require 'connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $no_hp = $_POST['no_hp'];
  $query = $conn->prepare("INSERT INTO tb_pengguna (nama, email, password, no_hp) VALUES (?, ?, ?, ?)");
  $query->bind_param("ssss", $nama, $email, $password, $no_hp);
  if ($query->execute()) {
    header("Location: login.php");
    exit;
  } else {
    $error = "Gagal mendaftar!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Pengguna</title>
<link rel="stylesheet" href="modif.css">
</head>
<body class="login-page">
  <div class="login-container">
    <h2>Daftar Akun Baru</h2>
    <form method="post">
      <input type="text" name="nama" placeholder="Nama Lengkap" required><br>
      <input type="email" name="email" placeholder="Email" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <input type="text" name="no_hp" placeholder="Nomor HP" required><br>
      <button type="submit">Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="login.php">Login</a></p>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
  </div>
</body>
</html>
