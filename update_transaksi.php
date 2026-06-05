<?php
$host = 'localhost';
$db = 'pos_system';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

$id = $_POST['id'];
$jumlah = $_POST['jumlah'];

$query = "SELECT * FROM transaksi_sementara WHERE id_transaksi_sementara = $id";
$result = $conn->query($query);
$row = $result->fetch_assoc();

$total = $row['harga'] * $jumlah;
$query = "UPDATE transaksi_sementara SET jumlah = $jumlah, total = $total WHERE id_transaksi_sementara = $id";
$conn->query($query);

echo 'Transaksi berhasil diperbarui!';
?>
