<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "jenskin");

if(isset($_POST['login'])){
    $username = $_POST['login_user'];
    $password = $_POST['login_pass'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE nama='$username'");
    $user = mysqli_fetch_assoc($query);

    if($user && $password == $user['password']){

        $_SESSION['id'] = $user['id'];
        $_SESSION['login'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        // cookie (optional)
        setcookie("user", $user['id'], time() + (60*60*24*7), "/");

        if($user['role'] == 'admin'){
            header("Location: admin/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;

    } else {
        echo "Login gagal!";
    }
}
?>