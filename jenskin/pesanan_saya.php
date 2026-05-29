<?php
session_start();

if(!isset($_SESSION['id']) && isset($_COOKIE['user'])){
    $_SESSION['id'] = $_COOKIE['user'];
}

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "jenskin");

$id_user = $_SESSION['id'];

$data = mysqli_query($conn, "SELECT * FROM orders WHERE user_id='$id_user' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pesanan Saya</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body {
    font-family: 'Poppins', sans-serif;
}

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
    letter-spacing: 1px;
}

.nav-link {
    font-weight: 500;
}

.nav-link:hover {
    color: #f48ca5 !important;
}

.search-input {
    border-radius: 20px;
}

.hero-text {
    position: absolute;
    top: 50%;
    left: 8%;
    transform: translateY(-50%);
    color: white;
}

.hero-text h1 {
    font-size: 48px;
    font-weight: bold;
}

.btn-pink {
    background: #f48ca5;
    color: white;
}

.btn-pink:hover {
    background: #e0638d;
    color: white;
}

.product-card img {
    height: 250px;
    object-fit: cover;
}

footer {
    background: #111;
    color: white;
    padding: 30px 0;
}

.status {
    padding: 5px 10px;
    border-radius: 10px;
    font-size: 12px;
}

.diproses { background: orange; color: white; }
.selesai { background: green; color: white; }
</style>
</head>

<body>

<!-- TOP BAR -->
<div class="top-bar">
    GET 15% FOR 1ST ORDER
</div>

<!-- HEADER -->
<div class="border-bottom">

    <div class="container-fluid py-3">
    <div class="row align-items-center">

        <!-- Kiri kosong -->
        <div class="col-4"></div>

        <!-- Brand di tengah -->
        <div class="col-4 text-center">
            <h2 class="logo-text m-0">JENNSKIN NATURALS</h2>
        </div>

        <!-- Icon kanan -->
        <div class="col-4 d-flex justify-content-end align-items-center gap-3 pe-4">

            <a href="cs.php" class="text-dark">
                <i class="bi bi-envelope fs-4"></i>
            </a>

        <div class="dropdown">
			<a href="#" class="text-dark" data-bs-toggle="dropdown">
			<i class="bi bi-person fs-4"></i>
			</a>

			<ul class="dropdown-menu dropdown-menu-end">

                <?php if(isset($_SESSION['nama'])): ?>
                    <li><span class="dropdown-item-text">
                        Halo, <?php echo $_SESSION['nama']; ?>
                    </span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                <?php else: ?>
                    
                    <a class="dropdown-item" href="login.php">
                        Login
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="register.php">
                        Daftar
                    </a>
                </li>
            <?php endif; ?>

			</ul>
		</div>
        </div>

    </div>
</div>

    <!-- MENU -->
    <div class="container">
        <nav class="nav justify-content-center pb-2">
            <a class="nav-link text-dark" href="index.php">Home</a>

            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-dark" a href="#" data-bs-toggle="dropdown">
                    Skincare
                </a>
                <ul class="dropdown-menu">
				    <li><a class="dropdown-item" a href="facialwash.php">Facial Wash</a></li>
                    <li><a class="dropdown-item" a href="toner.php">Toner</a></li>
                    <li><a class="dropdown-item" a href="serum.php">Serum</a></li>
					<li><a class="dropdown-item" a href="moisturizer.php">Moisturizer</a></li>
					<li><a class="dropdown-item" a href="lipserum.php">Lip Serum</a></li>
                </ul>
            </div>
			
			<div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-dark" a href="#" data-bs-toggle="dropdown">
                    Bodycare
                </a>
                <ul class="dropdown-menu">
				    <li><a class="dropdown-item" href="deodorant.php">Deodorant Spray</a></li>
                </ul>
            </div>
			
			<div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-dark" a href="#" data-bs-toggle="dropdown">
                    Fiber Drink
                </a>
                <ul class="dropdown-menu">
				    <li><a class="dropdown-item" a href="jensbelly.php">Jens Belly</a></li>
                </ul>
            </div>
			
            <a class="nav-link text-dark" href="#">Tentang</a>

            <?php if(isset($_SESSION['id'])): ?>
                <a class="nav-link text-dark" href="pesanan_saya.php">Pesanan Saya</a>
            <?php endif; ?>

        </nav>
    </div>

</div>

<style>
body {
    font-family: 'Poppins', sans-serif;
}

.logo-text {
    color: #f48ca5;
    font-weight: bold;
}

.btn-pink {
    background: #f48ca5;
    color: white;
}

.btn-pink:hover {
    background: #e0638d;
    color: white;
}
</style>
</head>
<body>

<div class="container">

<div class="container mt-5">
<h3 class="mb-4">Pesanan Saya</h3>

<?php while($row = mysqli_fetch_assoc($data)) { ?>

<div class="card mb-3 shadow-sm">
<div class="card-body d-flex justify-content-between align-items-start">

    <!-- KIRI (TEXT) -->
    <div>
        <h5><?= $row['produk']; ?></h5>
        <?php if(!empty($row['varian'])) { ?>
            <p class="mb-1">Varian: <?= $row['varian']; ?></p>
        <?php } ?>
        <p class="mb-1">Jumlah: <?= $row['jumlah']; ?></p>
        <p class="mb-1">Metode: <?= $row['pembayaran']; ?></p>
        <p class="mb-1">
            Total: Rp. <?= number_format($row['jumlah'] * $row['harga'], 0, ',', '.'); ?>
        </p>
    </div>

    <!-- KANAN (GAMBAR + STATUS) -->
    <div class="text-center d-flex flex-column align-items-center">
        <?php if($row['gambar'] != "") { ?>
            <img src="assets/img/<?= $row['gambar']; ?>" width="120" class="mb-2 rounded">
        <?php } ?>

        <?php
        $status = $row['status'] ?? 'pending';

        if($status == 'pending'){
            echo '<span class="badge bg-secondary">
                    <i class="bi bi-clock"></i> Pending
                </span>';
        }
        elseif($status == 'diproses'){
            echo '<span class="badge bg-warning text-dark">
                    <i class="bi bi-gear"></i> Diproses
                </span>';
        }
        elseif($status == 'selesai'){
            echo '<span class="badge bg-success">
                    <i class="bi bi-check-circle"></i> Selesai
                </span>';
        }
        ?>
    </div>

</div>
</div>

<?php } ?>

</div>

</div>
<footer class="text-center">© 2026 Jenskin Naturals</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>