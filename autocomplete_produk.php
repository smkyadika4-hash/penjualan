<?php
$host = 'localhost';  // Ganti dengan host Anda jika berbeda
$db = 'pos_system';   // Ganti dengan nama database Anda
$user = 'root';       // Ganti dengan username Anda
$pass = '';           // Ganti dengan password Anda

// Membuat koneksi ke database
$conn = new mysqli($host, $user, $pass, $db);

// Mengecek apakah koneksi berhasil
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$term = $_GET['term'] ?? '';  // Menangkap query pencarian

// Query untuk mencari produk berdasarkan nama yang dimulai dengan input pencarian
$query = "SELECT id_produk, nama_produk FROM produk WHERE nama_produk LIKE '%$term%' LIMIT 10";
$result = $conn->query($query);

$produk = [];
// Menyusun hasil query ke dalam array yang akan dikirim ke client
while ($row = $result->fetch_assoc()) {
    $produk[] = [
        'label' => $row['nama_produk'],  // Nama produk untuk autocomplete
        'value' => $row['id_produk']    // ID produk untuk digunakan dalam transaksi
    ];
}

// Mengembalikan hasil dalam format JSON
echo json_encode($produk);

// Menutup koneksi
$conn->close();
?>
