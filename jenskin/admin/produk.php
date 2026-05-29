<?php
session_start();
include '../koneksi.php';
$notif = mysqli_num_rows(mysqli_query($conn, 
"SELECT * FROM chat WHERE pengirim='user' AND dibaca='no'"));

if($_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

// TAMBAH PRODUK
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if($gambar != ""){
        move_uploaded_file($tmp, "../upload/" . $gambar);
    }

    mysqli_query($conn, "INSERT INTO produk (nama, harga, gambar) VALUES ('$nama','$harga','$gambar')");
}

// HAPUS PRODUK
if(isset($_GET['hapus'])){
    mysqli_query($conn, "DELETE FROM produk WHERE id='$_GET[hapus]'");
}

// AMBIL DATA (INI YANG SERING ERROR)
$data = mysqli_query($conn, "SELECT * FROM produk");

if(!$data){
    die("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body { font-family: 'Poppins'; background:#fff5f8; }

.top-bar {
    background: black;
    color: white;
    text-align: center;
    padding: 8px;
    font-size: 14px;
}

.logo-text {
    color:#f48ca5;
    font-weight:bold;
}

.nav-link:hover {
    color:#f48ca5 !important;
}

.btn-pink {
    background:#f48ca5;
    color:white;
}

.btn-pink:hover {
    background:#e0638d;
}

.card {
    border-radius:15px;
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

<!-- CONTENT -->
<div class="container mt-4">

<h3 class="text-center mb-4" style="color:#f48ca5;">🧴 Kelola Produk</h3>

<!-- FORM TAMBAH -->
<div class="card p-3 mb-4">
<form method="POST" enctype="multipart/form-data">
<input type="text" name="nama" class="form-control mb-2" placeholder="Nama Produk" required>
<input type="number" name="harga" class="form-control mb-2" placeholder="Harga" required>
<input type="file" name="gambar" class="form-control mb-2" required>

<button name="tambah" class="btn btn-pink w-100">Tambah Produk</button>
</form>
</div>

<!-- LIST PRODUK -->
<div class="row">
<?php while($row = mysqli_fetch_assoc($data)) { ?>
<div class="col-md-4 mb-4">
<div class="card p-3 text-center shadow-sm">

<img src="../assets/img/<?= $row['gambar']; ?>"
    style="height:150px;
    object-fit:cover;" 
    class="mb-2 rounded">

<h5><?= $row['nama_produk']; ?></h5>
<p>Rp <?= number_format($row['harga'],0,',','.'); ?></p>

<a href="?hapus=<?= $row['id']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus produk?')">
Hapus
</a>

</div>
</div>
<?php } ?>
</div>

</div>

<!-- FOOTER -->
<footer class="text-center mt-5 p-3" style="background:#111; color:white;">
© 2026 Jenskin Naturals
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>