<?php
require 'connect.php';

if (!isset($_GET['id_bus'])) {
    die("ID Bus tidak ditemukan.");
}

$id_bus = intval($_GET['id_bus']);
$query = $conn->query("SELECT * FROM tb_bus WHERE id_bus = $id_bus");
$bus = $query->fetch_assoc();

if (!$bus) {
    die("Data bus tidak ditemukan di database.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pesan Tiket - <?= htmlspecialchars($bus['nama_bus']) ?></title>
  <link rel="stylesheet" href="">
  <style>

/* 🎨 Reset & Font */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

/* 🌈 Background Gradien Futuristik */
body {
  background: linear-gradient(135deg, #1f1c2c, #928dab);
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-start;
  padding: 40px 15px;
  color: #f0f0f0;
}

/* 🚌 JUDUL HALAMAN */
h2 {
  text-align: center;
  color: #ffffff;
  margin-bottom: 35px;
  font-size: 30px;
  letter-spacing: 1px;
  text-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
  animation: fadeInDown 0.8s ease;
}

/* 🧾 CARD INFO BUS */
.bus-info {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.25);
  border-radius: 16px;
  padding: 25px;
  max-width: 520px;
  width: 100%;
  margin-bottom: 25px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
  animation: fadeIn 1s ease;
}

.bus-info p {
  margin-bottom: 8px;
  font-size: 15px;
  color: #f5f5f5;
}

.bus-info strong {
  color: #00e5ff;
}

/* 🧍‍♂️ FORM PEMESANAN */
form {
  background: rgba(255, 255, 255, 0.12);
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.25);
  border-radius: 16px;
  padding: 30px;
  max-width: 520px;
  width: 100%;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
  animation: fadeInUp 1s ease;
}

label {
  display: block;
  font-weight: 600;
  margin-bottom: 6px;
  color: #ffffff;
}

input[type="text"],
input[type="email"],
input[type="number"] {
  width: 100%;
  padding: 12px;
  border-radius: 10px;
  border: none;
  background: rgba(255, 255, 255, 0.15);
  color: #fff;
  margin-bottom: 18px;
  font-size: 15px;
  transition: all 0.3s ease;
}

input:focus {
  outline: none;
  background: rgba(255, 255, 255, 0.25);
  box-shadow: 0 0 10px rgba(0, 229, 255, 0.5);
}

/* 💚 TOMBOL PESAN */
button {
  background: linear-gradient(135deg, #00e5ff, #0072ff);
  color: #fff;
  border: none;
  padding: 12px;
  border-radius: 10px;
  width: 100%;
  cursor: pointer;
  font-size: 16px;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 4px 10px rgba(0, 229, 255, 0.3);
}

button:hover {
  transform: scale(1.05);
  box-shadow: 0 6px 16px rgba(0, 229, 255, 0.5);
}

/* 🔙 LINK KEMBALI */
p a {
  display: inline-block;
  text-decoration: none;
  color: #fff;
  font-weight: 500;
  background: linear-gradient(135deg, #ff1744, #d50000);
  padding: 10px 18px;
  border-radius: 10px;
  margin: 25px auto 0;
  transition: all 0.3s ease;
  box-shadow: 0 4px 10px rgba(255, 23, 68, 0.3);
}

p a:hover {
  transform: scale(1.08);
  box-shadow: 0 6px 16px rgba(255, 23, 68, 0.5);
}

/* 📱 RESPONSIVE */
@media (max-width: 600px) {
  h2 {
    font-size: 22px;
  }
  form, .bus-info {
    width: 90%;
    padding: 20px;
  }
}

/* ✨ Animations */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}


  </style>
</head>
<body>
  <h2>Pesan Tiket Bus</h2>

  <div class="bus-info">
    <p><strong>Nama Bus:</strong> <?= htmlspecialchars($bus['nama_bus']) ?></p>
    <p><strong>Kelas:</strong> <?= htmlspecialchars($bus['kelas']) ?></p>
    <p><strong>Rute:</strong> <?= htmlspecialchars($bus['asal'] . " - " . $bus['tujuan']) ?></p>
    <p><strong>Harga Tiket:</strong> Rp <?= number_format($bus['harga_tiket'], 0, ',', '.') ?></p>
    <p><strong>Jam Berangkat:</strong> <?= htmlspecialchars($bus['jam_berangkat']) ?></p>
    <p><strong>Jam Tiba:</strong> <?= htmlspecialchars($bus['jam_tiba']) ?></p>
    <p><strong>Tanggal Berangkat:</strong> <?= htmlspecialchars($bus['tanggal_berangkat']) ?></p>
    <p><strong>Kursi Tersedia:</strong> <?= htmlspecialchars($bus['jumlah_kursi']) ?></p>
  </div>

  <form action="act_pesan.php" method="POST">
    <input type="hidden" name="id_bus" value="<?= $bus['id_bus'] ?>">

    <label>Nama Pemesan:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Email Pemesan:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Jumlah Tiket:</label><br>
    <input type="number" name="jumlah_tiket" min="1" max="<?= $bus['jumlah_kursi'] ?>" required><br><br>

    <button type="submit">Pesan Sekarang</button>
  </form>
    <p><a href="index.php">Kembali</a></p>
</body>
</html>