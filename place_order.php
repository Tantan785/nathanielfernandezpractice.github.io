<?php
session_start();
require_once 'includes/db.php'; // your PDO connection
require_once 'includes/functions.php';

$user_id = $_SESSION['user_id'] ?? 0;
$checkout_items = $_SESSION['checkout_items'] ?? [];

if(empty($user_id) || empty($checkout_items)){
    die("No items selected or you are not logged in. <a href='cart.php'>Go back</a>");
}

// Compute total
$price_per_item = 159; // Same as cart
$total = count($checkout_items) * $price_per_item;

// Save order
try {
    $stmt = $conn->prepare("INSERT INTO orders (user_id, items, total, status, created_at) VALUES (:user_id, :items, :total, :status, :created_at)");
    $stmt->execute([
        ':user_id' => $user_id,
        ':items' => json_encode($checkout_items),
        ':total' => $total,
        ':status' => 'Pending',
        ':created_at' => date('Y-m-d H:i:s')
    ]);

    // Clear checkout items from session
    unset($_SESSION['checkout_items']);

    echo "<p>Order placed successfully! <a href='orders.php'>View My Orders</a></p>";
} catch(PDOException $e){
    echo "Error placing order: " . $e->getMessage();
}
