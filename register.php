<?php
session_start();
require_once "includes/functions.php";

// provide fallback registerUser if not defined in included functions.php
if(!function_exists('registerUser')){
    function registerUser($name, $email, $password){
        $name = trim($name);
        $email = filter_var(trim($email), FILTER_VALIDATE_EMAIL);
        $password = trim($password);
        if(!$name || !$email || strlen($password) < 6){
            return false;
        }

        // ensure data directory exists
        $dataDir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
        if(!is_dir($dataDir)){
            @mkdir($dataDir, 0755, true);
        }
        $file = $dataDir . DIRECTORY_SEPARATOR . 'users.json';
        $users = [];
        if(file_exists($file)){
            $json = file_get_contents($file);
            $users = json_decode($json, true) ?: [];
        }

        // check email uniqueness
        foreach($users as $u){
            if(isset($u['email']) && strtolower($u['email']) === strtolower($email)){
                return false;
            }
        }

        $id = time() . mt_rand(100,999);
        $newUser = [
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => date('c')
        ];
        $users[] = $newUser;
        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));
        return $newUser;
    }
}

if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$message = "";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = registerUser($name, $email, $password);
    if($user){
        $_SESSION['user_id'] = $user['id'];
        header("Location: index.php");
        exit;
    } else {
        $message = "Email already registered or invalid data.";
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
        <h2>Create Account</h2>
        <p>Register to start customizing your wallet.</p>

        <?php if($message): ?>
            <p style="color:red; margin-bottom:15px;"><?= $message ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>

        <p style="text-align:center; margin:20px 0; color:#aaa;">or continue with</p>

        <div class="oauth-buttons">
            <a href="#" class="oauth-btn google">Google</a>
            <a href="#" class="oauth-btn facebook">Facebook</a>
            <a href="#" class="oauth-btn apple">Apple</a>
        </div>

        <a href="login.php">Already have an account? Login</a>
    </div>

</div>
</body>
</html>
