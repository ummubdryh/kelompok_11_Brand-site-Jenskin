<?php
session_start();

// hapus semua isi session
$_SESSION = [];

// hancurkan session
session_destroy();

// hapus cookie PHPSESSID
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// hapus cookie user
setcookie("user", "", time() - 3600, "/");

header("Location: login.php");
exit;
?>