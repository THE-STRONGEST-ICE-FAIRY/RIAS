<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../1 - login/1 - login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="2 - home.css">

    <script>
        history.pushState(null, '', '/RIAS/Home');
    </script>
</head>
<body>
    <h2>Welcome!</h2>
    <p>You are logged in.</p>
    <a href="zbin\3 - pages\2 - home\logout.php"><button>Logout</button></a>
    <a href="zbin\3 - pages\2 - home\delete_account.php" onclick="return confirm('Are you sure? This cannot be undone.');"><button>Delete Account</button></a>
</body>
</html>
