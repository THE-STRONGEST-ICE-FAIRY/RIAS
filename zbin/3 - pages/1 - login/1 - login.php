<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <link rel="stylesheet" href="2 - login.css">

    <script>
        history.pushState(null, '', '/RIAS');
    </script>
</head>
<body>
    <h2>Login</h2>
    <form method="post" action="RIAS\zbin\3 - pages\1 - login\login_check.php">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
    </form>

    <p style="color:red;">
        <?php if (isset($_GET['error'])) echo htmlspecialchars($_GET['error']); ?>
    </p>

    <hr>

    <h3>Register</h3>
    <form method="post" action="RIAS\zbin\3 - pages\1 - login\registration.php">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="register">Register</button>
    </form>

    <p style="color:green;">
        <?php if (isset($_GET['msg'])) echo htmlspecialchars($_GET['msg']); ?>
    </p>
</body>
</html>
