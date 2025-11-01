<?php
session_start();
session_destroy();
header("Location: ../1 - login/1 - login.php");
exit();
?>