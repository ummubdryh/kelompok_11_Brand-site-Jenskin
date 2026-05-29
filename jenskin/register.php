<?php
session_start();
include 'koneksi.php';

if(isset($_POST['register'])){
    $username = $_POST['reg_user'];
    $email = $_POST['reg_email'];
    $password = $_POST['reg_pass'];

    mysqli_query($conn, "INSERT INTO users (nama,email,password,role)
    VALUES ('$username','$email','$password','user')");

    // 🔥 ambil data user
    $query = mysqli_query($conn, "SELECT * FROM users WHERE nama='$username'");
    $user = mysqli_fetch_assoc($query);

    // 🔥 set session (INI KUNCINYA)
    $_SESSION['id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role'];

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Jenskin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(to right, #f8f9fa, #ffe4ec);
    font-family: 'Poppins', sans-serif;
}

.login-box {
    max-width: 400px;
    margin: 100px auto;
    padding: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.logo {
    text-align: center;
    color: #f48ca5;
    font-weight: bold;
}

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

<div class="login-box">

    <div class="logo">
        <h3>JENNSKIN NATURALS</h3>
    </div>

    <h5 class="text-center mb-3">Create Account 💖</h5>

    <form method="POST">

        <input type="text" name="reg_user" class="form-control mb-3" placeholder="Username" required>

        <input type="email" name="reg_email" class="form-control mb-3" placeholder="Email" required>

        <input type="password" name="reg_pass" class="form-control mb-3" placeholder="Password" required>

        <button type="submit" name="register" class="btn btn-pink w-100">
            Daftar
        </button>

    </form>
</div>

</body>
</html>