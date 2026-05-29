<?php
include '../koneksi.php';

$data = mysqli_query($conn, "
SELECT COUNT(*) as total FROM chat 
WHERE pengirim='user' AND dibaca='no'
");

$row = mysqli_fetch_assoc($data);

echo $row['total'];