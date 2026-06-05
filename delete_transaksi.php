<?php
$host = 'localhost';
$db = 'pos_system';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

$id = $_POST['id'];

$query = "DELETE FROM transaksi_sementara WHERE id_transaksi_sementara = $id";
$conn->query($query);

echo 'Transaksi berhasil dihapus!';
?>
