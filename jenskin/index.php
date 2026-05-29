<?php
include 'session.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>JENN SKIN</title>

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
    width: 100%;
    aspect-ratio: 1/1;
    object-fit: cover;
}

footer {
    background: #111;
    color: white;
    padding: 30px 0;
}

.product-card {
    transition: 0.3s;
    cursor: pointer;
}

.product-card:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.product-card {
    transition: all 0.3s ease;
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

<div class="col-4"></div>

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
                <a class="nav-link dropdown-toggle text-dark" a href="bodycare.php" data-bs-toggle="dropdown">
                    Bodycare
                </a>
                <ul class="dropdown-menu">
				    <li><a class="dropdown-item" a href="deodorant.php">Deodorant Spray</a></li>
                </ul>
            </div>
			
			<div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-dark" a href="fiberdrink.php" data-bs-toggle="dropdown">
                    Fiber Drink
                </a>
                <ul class="dropdown-menu">
				    <li><a class="dropdown-item" a href="jensbelly.php">Jens Belly</a></li>
                </ul>
            </div>
			
            <a class="nav-link text-dark" href="tentang.php">Tentang</a>

            <?php if(isset($_SESSION['id'])): ?>
                <a class="nav-link text-dark" href="pesanan_saya.php">Pesanan Saya</a>
            <?php endif; ?>

        </nav>
    </div>

</div>

<!-- CAROUSEL -->
<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
<div class="carousel-inner">

    <div class="carousel-item active">
        <img src="assets/img/corasell1.png" class="d-block w-100" height="600">
        <div class="hero-text">
        </div>
    </div>

    <div class="carousel-item">
        <img src="assets/img/corasell2.jpg" class="d-block w-100" height="600">
        <div class="hero-text">
        </div>
    </div>
	
	<div class="carousel-item">
        <img src="assets/img/corasell3.png" class="d-block w-100" height="600">
        <div class="hero-text">
        </div>
    </div>

</div>

<button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
</button>
</div>

<!-- PRODUCT SECTION -->
<section class="container my-5">
<h2 class="text-center mb-4">Best Seller Products</h2>

<div class="row justify-content-center">

<div class="col-md-4 mb-4">
<a href="deodorant.php" style="text-decoration:none; color:inherit;">
<div class="card product-card shadow-sm">
<img src="assets/img/deo.png" class="card-img-top">
<div class="card-body text-center">
<h5>Deodorant Spray</h5>
<p>Rp.57.365</p>
</div>
</div>
</a>
</div>

<div class="col-md-4 mb-4">
<a href="jensbelly.php" style="text-decoration:none; color:inherit;">
<div class="card product-card shadow-sm">
<img src="assets/img/collagen.png" class="card-img-top">
<div class="card-body text-center">
<h5>Jens Belly</h5>
<p>Rp.162.000</p>
</div>
</div>
</a>
</div>

</div>
</section>

<!-- FOOTER -->
<footer>
<div class="container text-center">
<p>© 2026 Jenn Skin Store</p>
</div>
</footer>

<!-- MODAL DISKON (OPTIONAL) -->
<div class="modal fade" id="promoModal" tabindex="-1">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content p-4 text-center">

<div class="text-end">
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<h4>Join Us Now!</h4>
<p>Get 15% Off for your first order</p>

<form>
<input type="email" class="form-control mb-3" placeholder="Your e-mail (optional)">
<button type="submit" class="btn btn-dark w-100 mb-2">
Subscribe & Get Discount
</button>
</form>

<button class="btn btn-link text-muted" data-bs-dismiss="modal">
No Thanks
</button>

</div>
</div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // cek apakah sudah pernah tampil
    if (!localStorage.getItem("promoShown")) {

        var myModal = new bootstrap.Modal(document.getElementById('promoModal'));
        myModal.show();

        // tandai bahwa sudah pernah muncul
        localStorage.setItem("promoShown", "true");
    }

});
</script>
</script>
<!-- LOGIN -->
<div class="modal fade" id="loginModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content p-3">
<h5>Login</h5>

<form method="POST">
<input type="text" name="login_user" class="form-control mb-2" placeholder="Username">
<input type="password" name="login_pass" class="form-control mb-2" placeholder="Password">
<button type="submit" name="login" class="btn btn-dark w-100">Login</button>
</form>

</div>
</div>
</div>

<!-- DAFTAR -->
<div class="modal fade" id="registerModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content p-3">
<h5>Daftar</h5>

<form method="POST">
<input type="text" name="reg_user" class="form-control mb-2" placeholder="Username">
<input type="email" name="reg_email" class="form-control mb-2" placeholder="Email">
<input type="password" name="reg_pass" class="form-control mb-2" placeholder="Password">
<button type="submit" name="register" class="btn btn-success w-100">Daftar</button>
</form>

</div>
</div>
</div>
</body>
</html>