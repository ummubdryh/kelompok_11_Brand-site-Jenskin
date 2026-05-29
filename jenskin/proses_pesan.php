<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "jenskin");

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id'];

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$hp = $_POST['hp'];
$varian = $_POST['varian'];
$harga = $_POST['harga'];
$jumlah = $_POST['jumlah'];
$metode = $_POST['metode'];
$gambar = $_POST['gambar'];
$produk = $_POST['produk'];

// upload bukti (opsional)
$bukti = "";
var_dump($_FILES);
if(isset($_FILES['bukti']['name']) && $_FILES['bukti']['name'] != ""){
    $bukti = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];
    move_uploaded_file($tmp, "upload/" . $bukti);
}

$query = mysqli_query($conn, "INSERT INTO orders
(user_id, nama, alamat, nohp, varian, jumlah, pembayaran, bukti, harga, gambar, produk)
VALUES
('$id_user','$nama','$alamat','$hp','$varian','$jumlah','$metode','$bukti','$harga','$gambar','$produk')");
if($query){
    header("Location: pesanan_saya.php");
    exit;
} else {
    echo mysqli_error($conn);
}
?>