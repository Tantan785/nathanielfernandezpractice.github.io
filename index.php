<?php
session_start();
require_once "includes/functions.php";
require_once "includes/db.php"; // Database connection

// Redirect to login if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Fetch user info
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Optional: if user not found, logout
if(!$user){
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AOG Wallet Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <div class="header-container">
        <h1>Welcome, <?= htmlspecialchars($user['name'] ?? 'User') ?></h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</header>

<main>
    <div class="dashboard">
        <h2>Your Dashboard</h2>
        <p>Welcome to the AOG Wallet Store! Navigate to customize your wallet or view your orders.</p>

        <div class="dashboard-links">
            <a href="dashboard.php" class="btn">Select & Customize Wallet</a>
            <a href="cart.php" class="btn">View Cart</a>
            <a href="orders.php" class="btn">My Orders</a>
        </div>
    </div>
</main>

</body>
</html>
