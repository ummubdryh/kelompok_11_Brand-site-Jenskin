<?php
session_start();
include '../koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

// hapus user
if(isset($_GET['hapus'])){
    mysqli_query($conn, "DELETE FROM users WHERE id='$_GET[hapus]'");
}

$data = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { font-family:'Poppins'; background:#fff5f8; }

.top-bar {
    background: black;
    color: white;
    text-align: center;
    padding: 8px;
    font-size: 14px;
}
.logo-text { color:#f48ca5; font-weight:bold; }

.btn-pink { background:#f48ca5; color:white; }
.btn-pink:hover { background:#e0638d; }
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

<div class="container mt-4">

<h3 class="text-center mb-4" style="color:#f48ca5;">👤 Kelola User</h3>

<table class="table table-bordered bg-white">
<tr>
<th>Nama</th>
<th>Email</th>
<th>Role</th>
<th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
<td><?= $row['nama']; ?></td>
<td><?= $row['email']; ?></td>
<td><?= $row['role']; ?></td>
<td>
<a href="?hapus=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
</td>
</tr>
<?php } ?>

</table>

</div>

<!-- FOOTER -->
<footer class="text-center mt-5 p-3" style="background:#111; color:white;">
© 2026 Jenskin Naturals
</footer>

</body>
</html>