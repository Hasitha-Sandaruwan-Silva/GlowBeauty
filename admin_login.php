<?php
session_start();
include 'db_config.php';


if (isset($_POST['login_btn'])) {
    $username = $_POST['user'];
    $password = $_POST['pass'];

  
    if ($username == "admin" && $password == "glow123") {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | GLOW Beauty</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">

    <div class="login-container">
        <form method="POST" class="login-box">
            
            <div class="logo">GLOW <span>Beauty</span></div>
            
            <h2><i class="fas fa-user-shield"></i> Admin Login</h2>

            <?php if (isset($error)): ?>
                <p class="error-msg"><?= $error ?></p>
            <?php endif; ?>

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="user" required placeholder="Enter username">
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="pass" required placeholder="Enter password">
            </div>

            <button type="submit" name="login_btn" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> LOGIN
            </button>

            <a href="index.php" class="back-link">← Back to Store</a>
            
        </form>
    </div>

</body>
</html>