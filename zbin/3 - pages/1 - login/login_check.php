<?php
session_start();
require_once(__DIR__ . '/../../1 - database/db.php');
$location = "Location: ../2 - home/1 - home.php";

// Token auto-login
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $stmt = $conn->prepare('SELECT id FROM users WHERE token = ?');
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $_SESSION['user_id'] = $result->fetch_assoc()['id'];
        header($location);
        exit();
    } else {
        header("Location: 1 - login.php?error=Invalid token");
        exit();
    }
}

// Normal login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare('SELECT id, password FROM users WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            header($location);
            exit();
        } else {
            header("Location: 1 - login.php?error=Invalid credentials");
            exit();
        }
    } else {
        header("Location: 1 - login.php?error=Invalid credentials");
        exit();
    }
}
?>
