<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {

    $nama = $_POST['nama'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE nama='$nama'");
    $user = mysqli_fetch_assoc($query);

    if ($user) {

        if ($password == $user['password']) {

            $_SESSION['id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            
            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Jenskin</title>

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

    <h5 class="text-center mb-3">Welcome💖</h5>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger text-center">
            <?= $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="nama" class="form-control mb-3" placeholder="Username" required>

        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button type="submit" name="login" class="btn btn-pink w-100">
            Login
        </button>

    </form>

    <div class="text-center mt-3">
        <a href="index.php" class="text-muted">← Kembali ke Beranda</a>
    </div>

</div>

</body>
</html>