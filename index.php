<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Link jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Link jQuery UI untuk autocomplete -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    
    <script>
        $(document).ready(function() {
            // Inisialisasi Autocomplete
            $('#produk').autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: 'autocomplete_produk.php',
                        method: 'GET',
                        data: { term: request.term },
                        success: function(data) {
                            // Mengirim data produk ke autocomplete
                            response(JSON.parse(data));
                        }
                    });
                }
            });
        });
    </script>
</head>

<body>

<div class="container">
    <h2>Daftar Transaksi</h2>
    <table id="tabel-transaksi">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Status Pembayaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Data transaksi akan muncul di sini -->
        </tbody>
    </table>

    <h3>Tambah Transaksi</h3>
    <form id="form-transaksi">
        <label for="produk">Pilih Produk</label>
        <input type="text" id="produk" name="produk" placeholder="Cari Produk" autocomplete="off" required>
        <br>
        <label for="jumlah">Jumlah</label>
        <input type="number" id="jumlah" name="jumlah" required>
        <br>
        <button type="submit">Tambah ke Transaksi</button>
    </form>
</div>

<script>
// Autocomplete Produk
$(document).ready(function() {
    $('#produk').autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "autocomplete_produk.php",
                method: "GET",
                data: { term: request.term },
                success: function(data) {
                    response(JSON.parse(data));
                }
            });
        }
    });

    // Submit form transaksi
    $('#form-transaksi').on('submit', function(e) {
        e.preventDefault();
        const produk = $('#produk').val();
        const jumlah = $('#jumlah').val();

        $.ajax({
            url: 'add_transaksi.php',
            method: 'POST',
            data: { produk: produk, jumlah: jumlah },
            success: function(data) {
                loadTransaksi();
                alert('Transaksi berhasil ditambahkan!');
            }
        });
    });

    // Load transaksi terbaru
    function loadTransaksi() {
        $.ajax({
            url: 'load_transaksi.php',
            method: 'GET',
            success: function(data) {
                $('#tabel-transaksi tbody').html(data);
            }
        });
    }

    loadTransaksi();
});



$(document).on('click', '.update', function() {
    const id = $(this).data('id');
    const jumlah = $(this).closest('tr').find('.jumlah').val();

    $.ajax({
        url: 'update_transaksi.php',
        method: 'POST',
        data: { id: id, jumlah: jumlah },
        success: function() {
            loadTransaksi();
            alert('Transaksi berhasil diperbarui!');
        }
    });
});

$(document).on('click', '.delete', function() {
    const id = $(this).data('id');

    $.ajax({
        url: 'delete_transaksi.php',
        method: 'POST',
        data: { id: id },
        success: function() {
            loadTransaksi();
            alert('Transaksi berhasil dihapus!');
        }
    });
});



</script>


</body>
</html>
