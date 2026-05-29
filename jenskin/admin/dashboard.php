<?php
session_start();
include '../koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

// notif chat
$notif = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM chat WHERE pengirim='user' AND dibaca='no'"));

// grafik
$chart = mysqli_query($conn, "
SELECT produk, SUM(harga * jumlah) as total
FROM orders
GROUP BY produk
");

$label = [];
$total = [];

while($c = mysqli_fetch_assoc($chart)){
    $label[] = $c['produk'];
    $total[] = $c['total'];
}

// summary data
$total_pesanan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));
$total_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$total_produk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM produk"));

$pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT SUM(harga * jumlah) as total FROM orders
"));
$total_pendapatan = $pendapatan['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body { font-family:'Poppins'; background:#fff5f8; }

.logo-text { color:#f48ca5; font-weight:bold; }

.card-custom {
    background:#f48ca5;
    color:white;
    border-radius:15px;
}

.card-hover {
    transition:0.3s;
}
.card-hover:hover {
    transform:scale(1.05);
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.top-bar {
    background: black;
    color: white;
    text-align: center;
    padding: 8px;
    font-size: 14px;
}

.nav-link:hover {
    color: #f48ca5 !important;
}
</style>
</head>

<body>

<!-- TOP BAR -->
<div class="top-bar">GET 15% FOR 1ST ORDER</div>

<!-- HEADER -->
<div class="border-bottom">
<div class="container-fluid py-3">
<div class="row align-items-center">

<div class="col-4"></div>

<div class="col-4 text-center">
    <h2 class="logo-text m-0">JENNSKIN NATURALS</h2>
</div>

<div class="col-4 d-flex justify-content-end align-items-center gap-3 pe-4">

    <a href="chat.php" class="text-dark position-relative">
        <i class="bi bi-envelope fs-4"></i>

        <?php if($notif > 0){ ?>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            <?= $notif; ?>
        </span>
        <?php } ?>
    </a>

    <div class="dropdown">
        <a href="#" class="text-dark" data-bs-toggle="dropdown">
            <i class="bi bi-person fs-4"></i>
        </a>

        <ul class="dropdown-menu dropdown-menu-end">
            <li class="dropdown-item-text">
                Halo, <?= $_SESSION['nama']; ?>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li><a href="../logout.php" class="dropdown-item">Logout</a></li>
        </ul>
    </div>

</div>

</div>
</div>
</div>

<!-- NAVBAR -->
<div class="container">
<nav class="nav justify-content-center pb-2">
<a class="nav-link text-dark" href="dashboard.php">Dashboard</a>
<a class="nav-link text-dark" href="pesanan.php">Pesanan</a>
<a class="nav-link text-dark" href="produk.php">Produk</a>
<a class="nav-link text-dark" href="user.php">User</a>
</nav>
</div>

<!-- CONTENT -->
<div class="container mt-5">

<div class="row text-center">

<div class="col-md-3 mb-4">
<div class="card card-custom p-3 card-hover">
<i class="bi bi-box-seam fs-1 mb-2"></i>
<h6>Total Pesanan</h6>
<h3><?= $total_pesanan; ?></h3>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card card-custom p-3 card-hover">
<i class="bi bi-people fs-1 mb-2"></i>
<h6>Total User</h6>
<h3><?= $total_user; ?></h3>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card card-custom p-3 card-hover">
<i class="bi bi-bag fs-1 mb-2"></i>
<h6>Total Produk</h6>
<h3><?= $total_produk; ?></h3>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card card-custom p-3 card-hover">
<i class="bi bi-cash-stack fs-1 mb-2"></i>
<h6>Total Pendapatan</h6>
<h3>Rp <?= number_format($total_pendapatan); ?></h3>
</div>
</div>

</div>

<!-- GRAFIK -->
<div class="mt-5">
<h5 class="text-center mb-3">Grafik Penjualan</h5>
<canvas id="grafikPenjualan"></canvas>
</div>

</div>

<!-- FOOTER -->
<footer class="text-center mt-5 p-3" style="background:#111; color:white;">
© 2026 Jenskin Naturals
</footer>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('grafikPenjualan');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($label); ?>,
        datasets: [{
            label: 'Total Penjualan',
            data: <?= json_encode($total); ?>,
            borderWidth: 3,
            borderColor: '#f48ca5',
            backgroundColor: 'rgba(244,140,165,0.2)',
            tension: 0.4,
            fill: true
        }]
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>