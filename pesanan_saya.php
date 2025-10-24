<?php
require 'connect.php';

// Ambil semua data pemesanan beserta pembayaran
$query = "
  SELECT 
    p.id_pemesanan,
    pg.nama AS nama_pengguna,
    b.nama_bus,
    b.asal,
    b.tujuan,
    p.jumlah_tiket,
    p.total_harga,
    p.status_pemesanan,
    pay.metode_pembayaran,
    pay.jumlah_bayar,
    pay.status_pembayaran,
    pay.tanggal_bayar
  FROM tb_pemesanan p
  JOIN tb_bus b ON p.id_bus = b.id_bus
  JOIN tb_pengguna pg ON p.id_pengguna = pg.id_pengguna
  LEFT JOIN tb_pembayaran pay ON p.id_pemesanan = pay.id_pemesanan
  ORDER BY p.tanggal_pesan DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pesanan Tiket Bus</title>
  <link rel="stylesheet" href="">
  <style>
/* 🎨 RESET & FONT */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

/* 🌈 BACKGROUND GRADIEN FUTURISTIK */
body {
  background: linear-gradient(135deg, #1f1c2c, #928dab);
  min-height: 100vh;
  padding: 40px 20px;
  color: #f0f0f0;
  display: flex;
  flex-direction: column;
  align-items: center;
}

/* 🧾 JUDUL HALAMAN */
h2 {
  text-align: center;
  color: #ffffff;
  font-size: 30px;
  margin-bottom: 35px;
  letter-spacing: 1px;
  text-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
  animation: fadeInDown 0.8s ease;
}

/* 📊 TABEL DATA */
table {
  width: 100%;
  max-width: 1100px;
  border-collapse: collapse;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.25);
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
  animation: fadeIn 1s ease;
}

th, td {
  padding: 14px 10px;
  text-align: center;
  color: #f5f5f5;
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

th {
  background: rgba(0, 229, 255, 0.2);
  color: #00e5ff;
  text-transform: uppercase;
  font-size: 14px;
  letter-spacing: 0.5px;
}

tr:nth-child(even) {
  background: rgba(255, 255, 255, 0.05);
}

tr:hover {
  background: rgba(0, 229, 255, 0.15);
  transition: 0.3s;
}

/* 💳 TOMBOL BAYAR */
.btn-bayar {
  display: inline-block;
  background: linear-gradient(135deg, #00e5ff, #0072ff);
  color: #fff;
  padding: 8px 14px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 4px 10px rgba(0, 229, 255, 0.3);
}

.btn-bayar:hover {
  transform: scale(1.08);
  box-shadow: 0 6px 16px rgba(0, 229, 255, 0.5);
}

/* ⬅ LINK KEMBALI */
p a {
  display: inline-block;
  text-decoration: none;
  color: #fff;
  background: linear-gradient(135deg, #ff1744, #d50000);
  padding: 10px 18px;
  border-radius: 10px;
  font-weight: 500;
  transition: all 0.3s ease;
  box-shadow: 0 4px 10px rgba(255, 23, 68, 0.3);
}

p a:hover {
  transform: scale(1.08);
  box-shadow: 0 6px 16px rgba(255, 23, 68, 0.5);
}

/* 📱 RESPONSIVE */
@media (max-width: 900px) {
  table, th, td {
    font-size: 12px;
    padding: 8px;
  }

  h2 {
    font-size: 22px;
  }

  p a {
    padding: 8px 14px;
  }

  table {
    overflow-x: auto;
    display: block;
  }
}

/* ✨ ANIMATIONS */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}

  </style>
</head>
<body>
  <h2>Data Pemesanan Tiket Bus</h2>
  <table>
    <tr>
      <th>ID Pemesanan</th>
      <th>Nama Pengguna</th>
      <th>Nama Bus</th>
      <th>Rute</th>
      <th>Jumlah Tiket</th>
      <th>Total Harga</th>
      <th>Status Pemesanan</th>
      <th>Metode Pembayaran</th>
      <th>Jumlah Bayar</th>
      <th>Status Pembayaran</th>
      <th>Tanggal Bayar</th>
      <th>Aksi</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id_pemesanan'] ?></td>
          <td><?= htmlspecialchars($row['nama_pengguna']) ?></td>
          <td><?= htmlspecialchars($row['nama_bus']) ?></td>
          <td><?= htmlspecialchars($row['asal'] . " - " . $row['tujuan']) ?></td>
          <td><?= $row['jumlah_tiket'] ?></td>
          <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
          <td><?= htmlspecialchars($row['status_pemesanan']) ?></td>
          <td><?= htmlspecialchars($row['metode_pembayaran'] ?? '-') ?></td>
          <td><?= $row['jumlah_bayar'] ? 'Rp ' . number_format($row['jumlah_bayar'], 0, ',', '.') : '-' ?></td>
          <td><?= htmlspecialchars($row['status_pembayaran'] ?? '-') ?></td>
          <td><?= htmlspecialchars($row['tanggal_bayar'] ?? '-') ?></td>
          <td>
            <?php if ($row['status_pemesanan'] == 'Menunggu Pembayaran'): ?>
              <a href="pembayaran.php?id_pemesanan=<?= $row['id_pemesanan'] ?>" class="btn-bayar">Bayar Sekarang</a>
            <?php else: ?>
              <span style="color: gray;">-</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="12">Belum ada data pemesanan.</td></tr>
    <?php endif; ?>
  </table>

  <p style="margin-top:20px; text-align:center;">
    <a href="index.php">Kembali</a>
  </p>
</body>
</html>