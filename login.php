<?php
session_start();
require_once "includes/functions.php";

if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$message = "";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = loginUser($email, $password);

    if($user){
        $_SESSION['user_id'] = $user['id'];
        header("Location: index.php");
        exit;
    } else {
        $message = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>
<div class="auth-container">

    <div class="auth-left"></div>

    <div class="auth-right">
        <h2>Welcome Back</h2>
        <p>Login to continue.</p>

        <?php if($message): ?>
            <p style="color:red; margin-bottom:15px;"><?= $message ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <p style="text-align:center; margin:20px 0; color:#aaa;">or continue with</p>

        <div class="oauth-buttons">
            <a href="#" class="oauth-btn google">Google</a>
            <a href="#" class="oauth-btn facebook">Facebook</a>
            <a href="#" class="oauth-btn apple">Apple</a>
        </div>

        <a href="register.php">Don't have an account? Register</a>
    </div>

</div>
</body>
</html>
