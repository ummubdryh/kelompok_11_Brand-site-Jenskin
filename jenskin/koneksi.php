<?php
$conn = mysqli_connect("localhost", "root", "", "jenskin");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>