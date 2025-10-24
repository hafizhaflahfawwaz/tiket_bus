<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_bus = intval($_POST['id_bus']);
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $jumlah_tiket = intval($_POST['jumlah_tiket']);

    // 1️⃣ Cek bus
    $query_bus = $conn->query("SELECT * FROM tb_bus WHERE id_bus = $id_bus");
    $bus = $query_bus->fetch_assoc();
    if (!$bus) {
        die("Bus tidak ditemukan di database.");
    }

    // 2️⃣ Hitung total harga
    $total_harga = $bus['harga_tiket'] * $jumlah_tiket;

    // 3️⃣ Cek apakah pengguna sudah ada
    $stmt = $conn->prepare("SELECT id_pengguna FROM tb_pengguna WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $pengguna = $result->fetch_assoc();
        $id_pengguna = $pengguna['id_pengguna'];
    } else {
        // Tambahkan pengguna baru
        $password = password_hash("123456", PASSWORD_DEFAULT);
        $no_hp = '';
        $stmt2 = $conn->prepare("INSERT INTO tb_pengguna (nama, email, password, no_hp) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("ssss", $nama, $email, $password, $no_hp);
        $stmt2->execute();
        $id_pengguna = $conn->insert_id;
    }

    // 4️⃣ Simpan ke tb_pemesanan
    $stmt3 = $conn->prepare("INSERT INTO tb_pemesanan (id_pengguna, id_bus, jumlah_tiket, total_harga, status_pemesanan) VALUES (?, ?, ?, ?, 'Menunggu Pembayaran')");
    $stmt3->bind_param("iiid", $id_pengguna, $id_bus, $jumlah_tiket, $total_harga);

    if ($stmt3->execute()) {
        echo "<script>alert('Pemesanan berhasil! Total: Rp " . number_format($total_harga, 0, ',', '.') . "'); window.location='index.php';</script>";
    } else {
        echo "Gagal melakukan pemesanan: " . $stmt3->error;
    }
}
?>