<?php
$host = 'localhost';
$db = 'pos_system';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

$query = "SELECT * FROM transaksi_sementara
          INNER JOIN produk ON transaksi_sementara.id_produk = produk.id_produk";
$result = $conn->query($query);

$html = '';
while ($row = $result->fetch_assoc()) {
    $html .= "<tr>
                <td>{$row['id_transaksi_sementara']}</td>
                <td>{$row['nama_produk']}</td>
                <td><input type='number' value='{$row['jumlah']}' class='jumlah'></td>
                <td>{$row['total']}</td>
                <td>{$row['status']}</td>
                <td>
                    <button class='update' data-id='{$row['id_transaksi_sementara']}'>Update</button>
                    <button class='delete' data-id='{$row['id_transaksi_sementara']}'>Delete</button>
                </td>
              </tr>";
}

echo $html;
?>
