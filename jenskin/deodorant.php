<?php
include 'session.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Deodorant Spray - Jenskin Naturals</title>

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
                <a class="nav-link dropdown-toggle text-dark" a href="Skincare.php" data-bs-toggle="dropdown">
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
                <a class="nav-link dropdown-toggle text-dark" href="#" data-bs-toggle="dropdown">
                    Bodycare
                </a>
                <ul class="dropdown-menu">
				    <li><a class="dropdown-item" href="#">Deodorant Spray</a></li>
                </ul>
            </div>
			
			<div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-dark" href="fiberdrink.php" data-bs-toggle="dropdown">
                    Fiber Drink
                </a>
                <ul class="dropdown-menu">
				    <li><a class="dropdown-item" href="jensbelly.php">Jens Belly</a></li>
                </ul>
            </div>
			
            <a class="nav-link text-dark" href="tentang.php">Tentang</a>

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

.btn-pink {
    background: #f48ca5;
    color: white;
}

.btn-pink:hover {
    background: #e0638d;
    color: white;
}

.carousel-inner img {
    width: auto;
    max-height: 550px;
    display: block;
    margin: auto;
}


.variant-box {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    transition: 0.3s;
}

.variant-box:hover {
    border-color: #f48ca5;
}

.variant-box.active {
    background: #f48ca5;
    color: white;
    border-color: #f48ca5;
}

footer {
    background: #111;
    color: white;
    padding: 30px 0;
}
</style>
</head>

<body>

<div class="container my-5">
    <!-- Breadcrumb -->
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">
                DEODORANT SPRAY
            </li>
        </ol>
    </nav>

    <div class="row mt-4">
        <!-- IMAGE -->
        <div class="col-md-6">
            <div id="productCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-touch="true">

                <div class="carousel-inner rounded shadow-sm">
                    <div class="carousel-item active">
                        <img src="assets/img/deo.png " class="d-block w-100">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/baby.png" class="d-block w-100">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/img/bublegum.png" class="d-block w-100">
                    </div>
					<div class="carousel-item">
                        <img src="assets/img/jasmine.png" class="d-block w-100">
                    </div>
					<div class="carousel-item">
                        <img src="assets/img/sakura.png" class="d-block w-100">
                    </div>
					<div class="carousel-item">
                        <img src="assets/img/deovanila.png" class="d-block w-100">
                    </div>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>

            </div>
        </div>

        <!-- DETAIL -->
        <div class="col-md-6">

            <h2>Deodorant Spray</h2>
            <h4 class="text-muted">Rp.57.365</h4>
			
			
            <!-- DESKRIPSI -->
            <p class="mt-4">
               Deodorant Jennskin membantu mengurangi bau ketiak dan keringat berlebih, 
               serta memberikan sensasi segar sepanjang hari. 
               Diformulasikan tanpa bahan sintetis berbahaya.
            </p>

            <!-- MANFAAT -->
            <h6 class="fw-bold mt-3">Manfaat Produk:</h6>
            <ul>
                <li>Membantu Mengurangi Bau Pada Ketiak</li>
                <li>Membantu Mengurangi dan Mengontrol Keringat Berlebih</li>
                <li>Membantu Kulit Ketiak Tampak Lebih Cerah</li>
                <li>Membantu Mengurangi Chicken Skin</li>
                <li>Tidak Meninggalkan Noda Pada Baju</li>
            </ul>
			
			<!-- VARIAN -->
            <h6 class="fw-bold mt-3">Varian Aroma:</h6>
            <ul>
                <li>BABY FRESH - Segar Bedak Bayi</li>
                <li>BUBBLEGUM  - Segar Permen Karet</li>
                <li>JASMINE    - Manis Bunga Melati</li>
                <li>SAKURA     - Segar Bunga-Bunga</li>
                <li>VANILA     - Manis Kue</li>
            </ul>

            <!-- QTY -->
            <button class="btn btn-pink" onclick="cekLogin()">
                 <i class="bi bi-cart"></i> Beli Sekarang
            </button>
    </div>
</div>

<!-- CHECKOUT -->
<div id="checkoutForm" class="mt-4 p-4 border rounded" style="display:none;">

<h5>Checkout</h5>

<form action="proses_pesan.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">

<input type="hidden" name="produk" value="Deodorant Spray">
<input type="hidden" name="harga" value="57365">
<input type="hidden" name="gambar" value="deo.png">
<input type="text" name="nama" class="form-control mb-2" placeholder="Nama Lengkap" required>
<input type="text" name="alamat" class="form-control mb-2" placeholder="Alamat" required>
<input type="text" name="hp" class="form-control mb-2" placeholder="No HP" required>

<label>Varian</label>
<select name="rasa" class="form-control mb-2">
    <option value="">Pilih Varian</option>
    <option value="BABY FRESH">BABY FRESH</option>
    <option value="BUBBLEGUM">BUBBLEGUM</option>
    <option value="JASMINE">JASMINE</option>
    <option value="SAKURA">SAKURA</option>
    <option value="VANILA">VANILA</option>
</select>

<label>Jumlah</label>
<input type="number" name="jumlah" value="1" min="1" class="form-control mb-2">

<label>Metode Pembayaran</label>
<select name="metode" class="form-control mb-3" id="paymentMethod" onchange="showPayment(this.value)">
    <option value="">Pilih Metode Pembayaran</option>
    <option value="cod">COD</option>
    <option value="transfer">Transfer</option>
</select>

<!-- TRANSFER -->
<div id="paymentInfo" class="p-3 border rounded mt-3" style="display:none;">    <h6>Pembayaran Transfer</h6>

    <p><strong>Bank BCA</strong></p>
    <p>No Rekening: 1234567890</p>
    <p>Atas Nama: Jenskin Naturals</p>

    <hr>

    <p>Scan QR berikut:</p>
	<img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=JENNSKIN123" class="mb-2">
	
	<hr> 
	
    <label class="mt-3">Upload Bukti Pembayaran</label>
        <input type="file" name="bukti" id="bukti" class="form-control mt-3 mb-2" accept="image/*" onchange="previewImage(event)">    <img id="preview" style="display:none; max-width:200px;">
</div>

<button class="btn btn-success w-100">Pesan Sekarang</button>

</form>
</div>

</div>
</div>
</div>

<footer class="text-center">© 2026 Jenskin Naturals</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = "block";
    }
    reader.readAsDataURL(event.target.files[0]);
}

function showCheckout() {
    var form = document.getElementById("checkoutForm");

    if (form.style.display === "none") {
        form.style.display = "block";
    } else {
        form.style.display = "none";
    }
}

function validateForm() {
    var method = document.getElementById("paymentMethod").value;
    var bukti = document.getElementById("bukti").value;

    if (method === "transfer" && bukti === "") {
        alert("Upload bukti pembayaran dulu ya!");
        return false;
    }
    return true;
}

function showPayment(value) {
    var paymentDiv = document.getElementById("paymentInfo");

    if (value === "transfer") {
        paymentDiv.style.display = "block";
    } else {
        paymentDiv.style.display = "none";
    }
}

function cekLogin() {
    var isLogin = <?php echo isset($_SESSION['id']) ? 'true' : 'false'; ?>;

    if (!isLogin) {
        var pilih = confirm("Kamu belum login.\nOK = Untuk Login\nCancel = Untuk Daftar");

        if (pilih) {
            window.location.href = "login.php";
        } else {
            window.location.href = "register.php";
        }

        return; // ⛔ STOP di sini
    }

    // ✅ kalau sudah login baru boleh buka form
    showCheckout();
}

document.addEventListener("DOMContentLoaded", function(){
    document.getElementById("checkoutForm").style.display = "none";
});

</script>

</body>
</html>