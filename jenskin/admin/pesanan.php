<?php
session_start();
include '../koneksi.php';
$notif = mysqli_num_rows(mysqli_query($conn, 
"SELECT * FROM chat WHERE pengirim='user' AND dibaca='no'"));

// cek admin
if($_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

// update status
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id='$id'");
}

// ambil data
$data = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Kelola Pesanan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins'; background:#fff5f8;
    background: #fff5f8;
}

/* HEADER */
.top-bar {
    background: black;
    color: white;
    text-align: center;
    padding: 8px;
    font-size: 14px;
}

.logo-text {
    color: #f48ca5;
    font-weight: bold;
}

/* CARD */
.card {
    border: none;
    border-radius: 15px;
}

.card-body {
    background: #fff0f5;
    border-radius: 15px;
}

.card-hover {
    transition: 0.3s;
}
.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

/* STATUS */
.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    color: white;
    font-size: 12px;
}

.pending { background: #ffc107; }
.diproses { background: #0d6efd; }
.selesai { background: #28a745; }

/* BUTTON */
.btn-pink {
    background: #f48ca5;
    color: white;
}
.btn-pink:hover {
    background: #e0638d;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="top-bar">GET 15% FOR 1ST ORDER</div>

<div class="border-bottom">
<div class="container py-3 d-flex justify-content-between align-items-center">

<h4 class="logo-text m-0">JENNSKIN NATURALS</h4>

<a href="../logout.php" class="btn btn-sm btn-danger">Logout</a>
</div>
<div class="container">
<nav class="nav justify-content-center pb-2">

<a class="nav-link text-dark" href="dashboard.php">Dashboard</a>
<a class="nav-link text-dark" href="pesanan.php">Pesanan</a>
<a class="nav-link text-dark" href="produk.php">Produk</a>
<a class="nav-link text-dark" href="user.php">User</a>
</a>
</nav>
</div>
</div>

<!-- TITLE -->
<div class="container mt-4">
<h3 class="text-center mb-4" style="color:#f48ca5; font-weight:bold;">
💖 Kelola Pesanan
</h3>

<?php while($row = mysqli_fetch_assoc($data)) { 
$status = $row['status'] ?? 'pending';
?>

<div class="card mb-3 card-hover">
<div class="card-body">

<div class="row">

<!-- KIRI -->
<div class="col-md-8">
<h5 style="color:#f48ca5; font-weight:bold;">
    <?= $row['produk']; ?>
</h5>

<p>👤 <?= $row['nama']; ?></p>
<p>📍 <?= $row['alamat']; ?></p>
<p>📞 <?= $row['nohp']; ?></p>
<p>📦 Jumlah: <?= $row['jumlah']; ?></p>
<p>💳 <?= $row['pembayaran']; ?></p>

<p>
💰 Rp <?= number_format($row['harga'] * $row['jumlah'],0,',','.'); ?>
</p>

<span class="status-badge <?= $status; ?>">
<?= strtoupper($status); ?>
</span>
</div>

<!-- KANAN -->
<div class="col-md-4 text-center">

<?php if($row['bukti'] != "") { ?>
<img src="../upload/<?= $row['bukti']; ?>"
style="width:100px; height:100px; object-fit:cover;"
class="mb-2 rounded shadow">
<?php } ?>

<form method="POST">
<input type="hidden" name="id" value="<?= $row['id']; ?>">

<select name="status" class="form-select mb-2">
<option value="pending" <?= $status=='pending'?'selected':'' ?>>pending</option>
<option value="diproses" <?= $status=='diproses'?'selected':'' ?>>diproses</option>
<option value="selesai" <?= $status=='selesai'?'selected':'' ?>>selesai</option>
</select>

<button type="submit" name="update" class="btn btn-pink w-100">
Update Status
</button>
</form>

</div>

</div>
</div>
</div>

<?php } ?>

</div>

<!-- FOOTER -->
<footer class="text-center mt-5" style="background:#111; color:white; padding:20px;">
© 2026 Jenskin Naturals
</footer>

</body>
</html>