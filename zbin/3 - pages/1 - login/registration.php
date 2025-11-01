<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'D:\Repositories\xampp\RIAS\vendor\autoload.php';
require_once('D:\Repositories\xampp\RIAS\zbin\1 - database\db.php');

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $token = bin2hex(random_bytes(16));

    $stmt = $conn->prepare('INSERT INTO users (username, email, password, token) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $username, $email, $password, $token);

    if ($stmt->execute()) {
        $link = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF'], 3) . '/3 - pages/1 - login/login_check.php?token=' . $token;

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'ramsinternshipassessmentsystem@gmail.com';
            $mail->Password = 'mufj ovfs utiz vxvz';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
    
            $mail->setFrom('ramsinternshipassessmentsystem@gmail.com', 'Login System');
            $mail->addAddress('ramsinternshipassessmentsystem@gmail.com', $username);
    
            $mail->isHTML(true);
            $mail->Subject = 'Your Login Link';
            $mail->Body    = 'Click this link to log in: <a href="' . $link . '">' . $link . '</a>';
    
            $mail->send();
            header("Location: 1 - login.php?msg=Registration successful! Check your email for a login link.");
            exit();
        } catch (Exception $e) {
            header("Location: 1 - login.php?error=Email failed to send: " . urlencode($mail->ErrorInfo));
            exit();
        }
    } else {
        header("Location: 1 - login.php?error=Error registering user");
        exit();
    }
}
?>