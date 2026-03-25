<?php
session_start();
require_once 'includes/functions.php';
require_once 'includes/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'] ?? [];
$order_message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])){
    if(empty($cart)){
        $order_message = 'Your cart is empty!';
    } else {
        $customer_name = $_POST['customer_name'] ?? '';
        $customer_email = $_POST['customer_email'] ?? '';
        $customer_phone = $_POST['customer_phone'] ?? '';
        $customer_address = $_POST['customer_address'] ?? '';
        $payment_method = $_POST['payment_method'] ?? '';

        $items = json_encode($cart);
        $total = count($cart) * 159; // price per item

        try {
            $stmt = $conn->prepare("
                INSERT INTO orders (user_id, items, total, created_at)
                VALUES (:user_id, :items, :total, NOW())
            ");
            $stmt->execute([
                ':user_id' => $user_id,
                ':items' => $items,
                ':total' => $total
            ]);

            unset($_SESSION['cart']);
            $cart = [];
            $order_message = 'Order placed successfully!';
        } catch(PDOException $e){
            $order_message = 'Error placing order: ' . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<main class="checkout-container">
    <h2>Checkout</h2>

    <?php if($order_message): ?>
        <div class="order-message"><?= htmlspecialchars($order_message) ?></div>
    <?php endif; ?>

    <?php if(empty($cart)): ?>
        <div class="empty-cart-message">
            <p>Your cart is empty.</p>
            <a href="dashboard.php" class="btn-back">Go back to dashboard</a>
        </div>
    <?php else: ?>
        <div class="checkout-grid">
            <div class="checkout-form">
                <h3>Customer Information</h3>
                <form method="POST">
                    <label>Name</label>
                    <input type="text" name="customer_name" placeholder="Full Name" required>

                    <label>Email</label>
                    <input type="email" name="customer_email" placeholder="Email" required>

                    <label>Phone</label>
                    <input type="text" name="customer_phone" placeholder="Phone Number" required>

                    <label>Address</label>
                    <textarea name="customer_address" placeholder="Address" required></textarea>

                    <label>Payment Method</label>
                    <select name="payment_method" required>
                        <option value="Cash on Delivery">Cash on Delivery</option>
                        <option value="GCash">GCash</option>
                        <option value="Paypal">Paypal</option>
                    </select>

                    <button type="submit" name="place_order" class="btn-place-order">Place Order</button>
                </form>
            </div>

            <div class="checkout-cart">
                <h3>Your Cart</h3>
                <?php foreach($cart as $item): ?>
                    <div class="cart-item">
                        <div class="wallet-preview-small">
                            <?php 
                            $svg_file = 'assets/images/wallet_base'.$item['wallet_id'].'.svg';
                            if(file_exists($svg_file)) include($svg_file);
                            ?>
                            <p style="font-family:<?= htmlspecialchars($item['font']) ?>"><?= htmlspecialchars($item['name']) ?></p>
                            <div class="color-bars">
                                <span style="background:<?= $item['leather'] ?>;"></span>
                                <span style="background:<?= $item['lining'] ?>;"></span>
                                <span style="background:<?= $item['stitch'] ?>;"></span>
                                <span style="background:<?= $item['elastic'] ?>;"></span>
                            </div>
                        </div>
                        <p class="item-price">PHP 159</p>
                    </div>
                <?php endforeach; ?>
                <div class="cart-total">
                    <h4>Total:</h4>
                    <p>PHP <?= 159 * count($cart) ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<style>
.checkout-container {
    max-width: 1200px;
    margin: 50px auto;
    padding: 0 20px;
    font-family: 'Helvetica Neue', Arial, sans-serif;
}
.checkout-container h2 {
    text-align: center;
    font-size: 36px;
    margin-bottom: 40px;
    color:#0071e3;
    text-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
.order-message {
    text-align:center;
    color:green;
    font-weight:600;
    margin-bottom:30px;
    font-size:18px;
    animation: fadeIn 0.8s ease forwards;
}
.empty-cart-message {
    background:#f9f9f9;
    padding:50px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 15px 35px rgba(0,0,0,0.1);
    animation: fadeIn 0.8s ease forwards;
}
.empty-cart-message p {
    font-size:18px;
    margin-bottom:20px;
}
.empty-cart-message .btn-back {
    display:inline-block;
    padding:14px 28px;
    background:#0071e3;
    color:#fff;
    border-radius:14px;
    font-weight:600;
    text-decoration:none;
    transition: all 0.3s ease;
}
.empty-cart-message .btn-back:hover {
    background:#005bb5;
    transform: scale(1.05);
    box-shadow:0 12px 25px rgba(0,0,0,0.2);
}

/* Grid */
.checkout-grid {
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
    animation: slideUp 0.8s ease forwards;
}

/* Form and Cart */
.checkout-form, .checkout-cart {
    flex:1;
    min-width:320px;
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 35px rgba(0,0,0,0.1);
    background:#fff;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.checkout-form:hover, .checkout-cart:hover {
    transform: translateY(-5px);
    box-shadow:0 20px 40px rgba(0,0,0,0.15);
}

.checkout-form h3, .checkout-cart h3 {
    margin-bottom:25px;
    font-size:26px;
    color:#0071e3;
}
.checkout-form label {
    display:block;
    margin-top:15px;
    font-weight:600;
}
.checkout-form input, .checkout-form textarea, .checkout-form select {
    width:100%;
    padding:14px;
    margin-top:5px;
    border-radius:12px;
    border:1px solid #ccc;
    font-size:16px;
    transition: all 0.3s ease;
}
.checkout-form input:focus, .checkout-form textarea:focus, .checkout-form select:focus {
    outline:none;
    border-color:#0071e3;
    box-shadow:0 0 8px rgba(0,113,227,0.3);
}
.btn-place-order {
    margin-top:25px;
    padding:16px;
    background:#0071e3;
    color:#fff;
    border:none;
    border-radius:16px;
    font-weight:600;
    cursor:pointer;
    width:100%;
    transition: all 0.3s ease;
}
.btn-place-order:hover {
    background:#005bb5;
    transform: scale(1.05);
    box-shadow:0 10px 25px rgba(0,0,0,0.25);
}

/* Cart items */
.cart-item {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    margin-bottom:15px;
    padding-bottom:10px;
    border-bottom:1px solid #ddd;
    transition: all 0.3s ease;
}
.cart-item:hover {
    transform: scale(1.02);
}
.wallet-preview-small {
    width:80px;
    text-align:center;
}
.wallet-preview-small svg {
    width:100%;
    height:auto;
    border-radius:10px;
}
.color-bars {
    display:flex;
    justify-content:space-between;
    margin-top:5px;
}
.color-bars span {
    width:15px;
    height:10px;
    border-radius:3px;
}
.cart-total {
    display:flex;
    justify-content: space-between;
    margin-top:20px;
    font-size:20px;
    font-weight:700;
}
.item-price {
    font-weight:600;
    color:#0071e3;
}

/* Animations */
@keyframes fadeIn {
    0% { opacity:0; transform: translateY(-10px); }
    100% { opacity:1; transform: translateY(0); }
}
@keyframes slideUp {
    0% { opacity:0; transform: translateY(20px); }
    100% { opacity:1; transform: translateY(0); }
}
</style>
