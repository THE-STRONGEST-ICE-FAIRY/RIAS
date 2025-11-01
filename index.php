<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: zbin/3 - pages/2 - home/1 - home.php");
    exit();
} else {
    header("Location: zbin/3 - pages/1 - login/1 - login.php");
    exit();
}
?>