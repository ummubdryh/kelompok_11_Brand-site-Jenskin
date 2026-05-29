<?php
session_start();
include '../koneksi.php';

if($_SESSION['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

// ambil user unik
$users = mysqli_query($conn, "
SELECT DISTINCT user_id FROM chat ORDER BY user_id DESC
");

// pilih user
$selected = $_GET['user'] ?? null;

// balas
if(isset($_POST['balas'])){

    $user_id = $_POST['user_id'];
    $pesan = $_POST['pesan'];

    mysqli_query($conn, "INSERT INTO chat (user_id,pesan,pengirim,dibaca)
    VALUES ('$user_id','$pesan','admin','no')");

    header("Location: ?user=".$user_id);
    exit;
}

// ambil chat
if($selected){
    $chat = mysqli_query($conn, "
    SELECT * FROM chat WHERE user_id='$selected' ORDER BY id ASC
    ");

    mysqli_query($conn, "UPDATE chat SET dibaca='yes' 
    WHERE user_id='$selected' AND pengirim='user'");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Chat Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>

body{
    background: #fff5f8;
    font-family: 'Poppins', sans-serif;
}

/* HEADER */

.header-chat{
    background: white;
    padding: 18px;
    text-align: center;
    border-bottom: 1px solid #f1d7df;
    box-shadow: 0 2px 10px rgba(0,0,0,0.03);
}

.header-chat h3{
    color: #f48ca5;
    margin: 0;
    font-weight: 600;
}

/* CARD */

.main-card{
    background: white;
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
}

/* USER LIST */

.user-title{
    font-weight: 600;
    margin-bottom: 20px;
    color: #444;
}

.user-list{
    max-height: 500px;
    overflow-y: auto;
    padding-right: 5px;
}

.user-item{
    display: flex;
    align-items: center;
    justify-content: space-between;
    text-decoration: none;
    background: #fff;
    border: 1px solid #f1d7df;
    padding: 14px 16px;
    border-radius: 15px;
    margin-bottom: 12px;
    transition: 0.2s;
    color: #333;
}

.user-item:hover{
    background: #fff0f5;
    transform: translateY(-2px);
    color: #f48ca5;
}

.user-left{
    display: flex;
    align-items: center;
    gap: 12px;
}

.user-icon{
    width: 45px;
    height: 45px;
    background: #ffe1ea;
    color: #f48ca5;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 20px;
}

/* CHAT AREA */

.chat-header{
    background: #fff0f5;
    padding: 12px 18px;
    border-radius: 15px;
    margin-bottom: 15px;
    font-weight: 600;
    color: #f48ca5;
}

.chat-box{
    height: 400px;
    overflow-y: auto;
    background: #fff;
    border: 1px solid #f1d7df;
    border-radius: 15px;
    padding: 15px;
}

/* CHAT */

.user{
    text-align: left;
    margin-bottom: 12px;
}

.admin{
    text-align: right;
    margin-bottom: 12px;
}

.bubble-user{
    background: #f1f1f1;
    color: #333;
    padding: 10px 14px;
    border-radius: 15px 15px 15px 5px;
    display: inline-block;
    max-width: 75%;
}

.bubble-admin{
    background: #f48ca5;
    color: white;
    padding: 10px 14px;
    border-radius: 15px 15px 5px 15px;
    display: inline-block;
    max-width: 75%;
}

/* INPUT */

.chat-input{
    border-radius: 12px;
    border: 1px solid #f1d7df;
    padding: 12px;
}

.chat-input:focus{
    border-color: #f48ca5;
    box-shadow: 0 0 0 0.15rem rgba(244,140,165,0.25);
}

.btn-chat{
    background: #f48ca5;
    color: white;
    border-radius: 12px;
    padding: 10px;
    border: none;
    transition: 0.2s;
}

.btn-chat:hover{
    background: #ec6f91;
    color: white;
}

.empty-chat{
    background: white;
    border-radius: 15px;
    padding: 40px;
    text-align: center;
    color: #999;
    border: 1px dashed #f1b7c6;
}

.back-btn{
    background: #ffe1ea;
    color: #f48ca5;
    border: none;
    border-radius: 10px;
    padding: 8px 14px;
    text-decoration: none;
    display: inline-block;
    margin-bottom: 12px;
}

.back-btn:hover{
    background: #ffd1de;
    color: #f48ca5;
}

</style>
</head>

<body>

<!-- HEADER -->
<div class="header-chat">
    <h3><i class="bi bi-chat-dots-fill"></i> Chat Admin</h3>
</div>

<div class="container py-4">

    <div class="main-card">

        <div class="row g-4">

            <!-- USER LIST -->
            <div class="col-md-4">

                <h5 class="user-title">
                    <i class="bi bi-people-fill"></i> User
                </h5>

                <div class="user-list">

                    <?php while($u = mysqli_fetch_assoc($users)) { ?>

                    <a href="?user=<?= $u['user_id']; ?>" class="user-item">

                        <div class="user-left">
                            <div class="user-icon">
                                <i class="bi bi-person-fill"></i>
                            </div>

                            <div>
                                User <?= $u['user_id']; ?>
                            </div>
                        </div>

                        <i class="bi bi-chevron-right"></i>

                    </a>

                    <?php } ?>

                </div>

            </div>

            <!-- CHAT -->
            <div class="col-md-8">

            <?php if($selected){ ?>

                <a href="dashboard.php" class="back-btn">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

                <div class="chat-header">
                    <i class="bi bi-person-circle"></i>
                    Chat dengan User <?= $selected; ?>
                </div>

                <div class="chat-box mb-3" id="chatBox">

                    <?php while($c = mysqli_fetch_assoc($chat)) { ?>

                        <?php if($c['pengirim']=='user'){ ?>

                            <div class="user">
                                <span class="bubble-user">
                                    <?= $c['pesan']; ?>
                                </span>
                            </div>

                        <?php } else { ?>

                            <div class="admin">
                                <span class="bubble-admin">
                                    <?= $c['pesan']; ?>
                                </span>
                            </div>

                        <?php } ?>

                    <?php } ?>

                </div>

                <form method="POST">

                    <input type="hidden" name="user_id" value="<?= $selected; ?>">

                    <div class="d-flex gap-2">

                        <input 
                        type="text" 
                        name="pesan" 
                        class="form-control chat-input"
                        placeholder="Ketik balasan..."
                        required>

                        <button name="balas" class="btn-chat px-4">
                            <i class="bi bi-send-fill"></i>
                        </button>

                    </div>

                </form>

            <?php } else { ?>

                <div class="empty-chat">
                    <i class="bi bi-chat-heart" style="font-size:55px; color:#f48ca5;"></i>
                    <h5 class="mt-3">Pilih user terlebih dahulu</h5>
                    <p>Silahkan pilih user di sebelah kiri untuk mulai chat.</p>
                </div>

            <?php } ?>

            </div>

        </div>

    </div>

</div>

<!-- SOUND -->
<audio id="notifSound">
<source src="notif.mp3" type="audio/mpeg">
</audio>

<!-- SCRIPT -->
<script>

let isTyping = false;

const input = document.querySelector('input[name="pesan"]');

if(input){

    input.addEventListener('focus', function(){
        isTyping = true;
    });

    input.addEventListener('blur', function(){
        isTyping = false;
    });

}

setInterval(function(){
    if(!isTyping){
        location.reload();
    }
}, 3000);

// auto scroll bawah
const chatBox = document.getElementById("chatBox");

if(chatBox){
    chatBox.scrollTop = chatBox.scrollHeight;
}

</script>

</body>
</html>