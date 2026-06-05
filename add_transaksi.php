<?php
$host = 'localhost';
$db = 'pos_system';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

$produk_id = $_POST['produk'];
$jumlah = $_POST['jumlah'];

$query = "SELECT * FROM produk WHERE id_produk = $produk_id";
$result = $conn->query($query);
$produk = $result->fetch_assoc();
$total = $produk['harga'] * $jumlah;

// Menyimpan transaksi sementara
$query = "INSERT INTO transaksi_sementara (id_produk, jumlah, harga, total) 
          VALUES ($produk_id, $jumlah, {$produk['harga']}, $total)";
$conn->query($query);

echo 'Transaksi berhasil!';
?>
