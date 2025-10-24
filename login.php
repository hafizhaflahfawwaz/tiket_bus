<?php
require 'connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];
  $query = $conn->prepare("SELECT * FROM tb_pengguna WHERE email=? AND password=?");
  $query->bind_param("ss", $email, $password);
  $query->execute();
  $result = $query->get_result();
  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $_SESSION['id_pengguna'] = $user['id_pengguna'];
    $_SESSION['nama'] = $user['nama'];
    header("Location: index.php");
    exit;
  } else {
    $error = "Email atau password salah!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Pengguna</title>
<link rel="stylesheet" href="modif.css">
</head>
<body class="login-page">
  <div class="login-container">
    <h2>Login Pengguna</h2>
    <form method="post">
      <input type="email" name="email" placeholder="Email" required><br>
      <input type="password" name="password" placeholder="Password" required><br>
      <button type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a href="register.php">Daftar</a></p>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
  </div>
</body>
</html>
