<?php
session_start();
require_once(__DIR__ . '../../../1 - database/db.php');

if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    session_destroy();
}

header("Location: ../../3 - pages/1 - login/1 - login.php");
exit();
?>
