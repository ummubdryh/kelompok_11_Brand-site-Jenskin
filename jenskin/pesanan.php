<?php
include 'session.php';

include "koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Pesanan Saya</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
<h3>Pesanan Saya</h3>

<table class="table table-bordered mt-3">
<tr>
    <th>Nama</th>
    <th>Produk</th>
    <th>Jumlah</th>
    <th>Pembayaran</th>
    <th>Status</th>
    <th>Bukti</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['produk'] ?></td>
    <td><?= $row['jumlah'] ?></td>
    <td><?= $row['metode'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <img src="upload/<?= $row['bukti'] ?>" width="80">
    </td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>