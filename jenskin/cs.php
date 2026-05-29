<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

// notif chat baru
$notif_baru = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM chat 
WHERE user_id='$user_id' 
AND pengirim='admin' 
AND dibaca='no'"));

// kirim pesan
if(isset($_POST['kirim'])){

    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    mysqli_query($conn, "INSERT INTO chat(user_id,pesan,pengirim,dibaca)
    VALUES('$user_id','$pesan','user','no')");

    header("Location: cs.php");
    exit;
}

// tombol cepat
if(isset($_GET['tanya'])){

    $pesan = mysqli_real_escape_string($conn, $_GET['tanya']);

    mysqli_query($conn, "INSERT INTO chat(user_id,pesan,pengirim,dibaca)
    VALUES('$user_id','$pesan','user','no')");

    header("Location: cs.php");
    exit;
}

// ambil chat
$data = mysqli_query($conn,
"SELECT * FROM chat 
WHERE user_id='$user_id'
ORDER BY id ASC");

// tandai dibaca
mysqli_query($conn,
"UPDATE chat SET dibaca='yes'
WHERE user_id='$user_id'
AND pengirim='admin'");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Customer Service</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>

body{
    background: linear-gradient(to bottom, #fff7fa, #fff0f5);
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
}

/* NAVBAR */

.navbar{
    background: white;
    border-bottom: 1px solid #f3d7df;
    box-shadow: 0 2px 15px rgba(0,0,0,0.03);
}

.navbar-brand{
    color: #f48ca5 !important;
    font-weight: 700;
    font-size: 22px;
}

.nav-link{
    color: #555 !important;
    font-weight: 500;
    transition: 0.2s;
}

.nav-link:hover{
    color: #f48ca5 !important;
}

.btn-logout{
    background: #f48ca5;
    color: white !important;
    border-radius: 10px;
    padding: 8px 18px;
    text-decoration: none;
    transition: 0.2s;
}

.btn-logout:hover{
    background: #ec6f91;
}

/* HEADER */

.header-chat{
    text-align: center;
    padding: 28px 0 10px;
}

.header-chat h3{
    color: #f48ca5;
    font-weight: 700;
}

/* MAIN */

.main-chat{
    width: 92%;
    max-width: 950px;
    margin: 20px auto;
    background: white;
    border-radius: 25px;
    padding: 25px;
    box-shadow: 0 10px 35px rgba(244,140,165,0.12);
}

/* QUICK BUTTON */

.quick-reply{
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.quick-reply a{
    text-decoration: none;
    background: #fff0f5;
    color: #f48ca5;
    padding: 10px 18px;
    border-radius: 12px;
    font-weight: 600;
    transition: 0.2s;
    box-shadow: 0 3px 10px rgba(0,0,0,0.04);
}

.quick-reply a:hover{
    background: #f48ca5;
    color: white;
    transform: translateY(-2px);
}

/* CHAT BOX */

.chat-box{
    height: 500px;
    overflow-y: auto;
    background: #fffafb;
    border: 1px solid #f7d8e2;
    border-radius: 22px;
    padding: 25px;
    scroll-behavior: smooth;
}

.chat-box::-webkit-scrollbar{
    width: 7px;
}

.chat-box::-webkit-scrollbar-thumb{
    background: #f4b6c5;
    border-radius: 20px;
}

/* CHAT */

.user,
.admin{
    display: flex;
    margin-bottom: 18px;
}

.user{
    justify-content: flex-end;
}

.admin{
    justify-content: flex-start;
}

/* BUBBLE */

.bubble-user{
    background: linear-gradient(135deg, #f48ca5, #ec6f91);
    color: white;
    padding: 13px 18px;
    border-radius: 18px 18px 5px 18px;
    max-width: 72%;
    line-height: 1.5;
    box-shadow: 0 4px 12px rgba(244,140,165,0.25);
    font-size: 15px;
}

.bubble-admin{
    background: #f1f3f5;
    color: #333;
    padding: 13px 18px;
    border-radius: 18px 18px 18px 5px;
    max-width: 72%;
    line-height: 1.5;
    box-shadow: 0 3px 8px rgba(0,0,0,0.04);
    font-size: 15px;
}

/* FORM */

.chat-form{
    margin-top: 18px;
}

.chat-input{
    border-radius: 15px;
    border: 1px solid #f1d7df;
    padding: 14px;
    font-size: 15px;
}

.chat-input:focus{
    border-color: #f48ca5;
    box-shadow: 0 0 0 0.15rem rgba(244,140,165,0.2);
}

/* BUTTON */

.btn-send{
    width: 100%;
    margin-top: 12px;
    border: none;
    background: linear-gradient(135deg, #f48ca5, #e63956);
    color: white;
    padding: 13px;
    border-radius: 15px;
    font-weight: 600;
    font-size: 15px;
    transition: 0.2s;
}

.btn-send:hover{
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(244,140,165,0.25);
}

/* EMPTY CHAT */

.empty-chat{
    text-align: center;
    color: #999;
    margin-top: 120px;
}

/* BADGE */

.notif{
    display: inline-block;
    background: #ff4d6d;
    color: white;
    padding: 3px 10px;
    border-radius: 50px;
    font-size: 12px;
    margin-left: 5px;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-light sticky-top">

    <div class="container">

        <a class="navbar-brand" href="#">
            <i class="bi bi-heart-fill"></i>
            JENNSKIN NATURALS
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item me-3">
                    <a class="nav-link" href="index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item me-3">
                    <a class="nav-link position-relative" href="cs.php">

                        Chat

                        <?php if($notif_baru > 0){ ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= $notif_baru; ?>
                        </span>
                        <?php } ?>

                    </a>
                </li>

                <li class="nav-item">
                    <a href="logout.php" class="btn-logout">
                        Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- HEADER -->

<div class="header-chat">

    <h3>
        <i class="bi bi-chat-heart-fill"></i>
        Customer Service
    </h3>

</div>

<!-- MAIN -->

<div class="main-chat">

    <!-- QUICK BUTTON -->

    <div class="quick-reply">

        <a href="?tanya=Produk masih ready?">
            Ready?
        </a>

        <a href="?tanya=Berapa lama pengiriman?">
            Pengiriman
        </a>

        <a href="?tanya=Bisa COD?">
            COD
        </a>

    </div>

    <!-- CHAT BOX -->

    <div class="chat-box" id="chatBox">

        <?php if(mysqli_num_rows($data) > 0){ ?>

            <?php while($row = mysqli_fetch_assoc($data)) { ?>

                <?php if($row['pengirim'] == 'user'){ ?>

                    <div class="user">

                        <div class="bubble-user">
                            <?= $row['pesan']; ?>
                        </div>

                    </div>

                <?php } else { ?>

                    <div class="admin">

                        <div class="bubble-admin">
                            <?= $row['pesan']; ?>
                        </div>

                    </div>

                <?php } ?>

            <?php } ?>

        <?php } else { ?>

            <div class="empty-chat">

                <i class="bi bi-chat-heart"
                style="font-size:65px; color:#f48ca5;"></i>

                <h5 class="mt-3">Belum ada pesan</h5>

                <p>Mulai chat dengan admin sekarang ✨</p>

            </div>

        <?php } ?>

    </div>

    <!-- FORM -->

    <form method="POST" class="chat-form">

        <input 
        type="text" 
        name="pesan"
        class="form-control chat-input"
        placeholder="Ketik pesan..."
        required>

        <button name="kirim" class="btn-send">
            <i class="bi bi-send-fill"></i>
            Kirim Pesan
        </button>

    </form>

</div>

<!-- SOUND -->

<audio id="notifSound">
    <source src="https://www.soundjay.com/buttons/sounds/button-3.mp3" type="audio/mpeg">
</audio>

<!-- SCRIPT -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<script>

// auto scroll bawah
const chatBox = document.getElementById("chatBox");

if(chatBox){
    chatBox.scrollTop = chatBox.scrollHeight;
}

</script>

</body>
</html>