<?php
session_start();
require_once 'includes/functions.php';
require_once 'includes/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user's orders
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle cancel request
$cancel_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order_id'])){
    $order_id = intval($_POST['cancel_order_id']);
    // Optional: You can update a 'cancel_request' field in your orders table
    // For now we just show confirmation
    $cancel_message = "Your request to cancel Order #$order_id has been received. Please contact our store at <strong>store@example.com</strong> or <strong>09123456789</strong> for confirmation.";
}

include 'includes/header.php';
?>

<main class="orders-container">
    <h2>My Orders</h2>

    <?php if($cancel_message): ?>
        <div class="cancel-message"><?= $cancel_message ?></div>
    <?php endif; ?>

    <?php if(empty($orders)): ?>
        <p>No orders found. Go back to <a href="dashboard.php">dashboard</a>.</p>
    <?php else: ?>
        <?php foreach($orders as $order): 
            $items = json_decode($order['items'], true) ?? [];
            $total = count($items) * 159; // price per item
        ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <strong>Order #<?= $order['id'] ?></strong> &nbsp;|&nbsp; <?= date('M d, Y H:i', strtotime($order['created_at'])) ?>
                    </div>
                    <div>Status: <span class="status <?= strtolower($order['status'] ?? 'pending') ?>"><?= htmlspecialchars($order['status'] ?? 'Pending') ?></span></div>
                </div>

                <div class="order-items">
                    <?php if(!empty($items)): ?>
                        <?php foreach($items as $item): ?>
                            <div class="order-item">
                                <p><strong><?= htmlspecialchars($item['name']) ?></strong> (<?= htmlspecialchars($item['font']) ?>)</p>
                                <div class="color-bars">
                                    <span style="background:<?= $item['leather'] ?>;"></span>
                                    <span style="background:<?= $item['lining'] ?>;"></span>
                                    <span style="background:<?= $item['stitch'] ?>;"></span>
                                    <span style="background:<?= $item['elastic'] ?>;"></span>
                                </div>
                                <p>PHP 159</p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No items found.</p>
                    <?php endif; ?>
                </div>

                <div class="order-footer">
                    <p><strong>Total:</strong> PHP <?= $total ?></p>

                    <?php if(($order['status'] ?? 'Pending') === 'Pending'): ?>
                        <form method="POST" class="cancel-form">
                            <input type="hidden" name="cancel_order_id" value="<?= $order['id'] ?>">
                            <button type="submit" class="cancel-btn">Request Cancel</button>
                        </form>
                    <?php else: ?>
                        <span class="cancelled-text">Cannot cancel</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>

<style>
.orders-container {
    max-width: 1200px;
    margin: 50px auto;
    padding: 0 20px;
    font-family:'Helvetica Neue', Arial, sans-serif;
}
.orders-container h2 {
    text-align:center;
    font-size:36px;
    margin-bottom:40px;
    color:#0071e3;
}
.cancel-message {
    background:#d4edda;
    color:#155724;
    padding:15px;
    border-radius:15px;
    margin-bottom:25px;
    text-align:center;
    font-weight:600;
    animation: fadeIn 0.8s ease forwards;
}
.order-card {
    background:#fff;
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
    box-shadow:0 15px 35px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.order-card:hover {
    transform: translateY(-5px);
    box-shadow:0 20px 40px rgba(0,0,0,0.15);
}
.order-header {
    display:flex;
    justify-content:space-between;
    margin-bottom:15px;
    font-weight:600;
}
.order-items {
    border-top:1px solid #eee;
    border-bottom:1px solid #eee;
    padding:15px 0;
}
.order-item {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:8px 0;
    border-bottom:1px dashed #ddd;
}
.order-item:last-child {
    border-bottom:none;
}
.color-bars {
    display:flex;
    gap:5px;
}
.color-bars span {
    width:20px;
    height:10px;
    border-radius:3px;
    display:inline-block;
}
.order-footer {
    margin-top:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.cancel-btn {
    background:#ff4d4d;
    color:#fff;
    border:none;
    padding:10px 18px;
    border-radius:12px;
    cursor:pointer;
    transition:all 0.3s ease;
}
.cancel-btn:hover {
    background:#cc0000;
    transform:scale(1.05);
    box-shadow:0 10px 20px rgba(0,0,0,0.15);
}
.cancelled-text {
    color:#888;
    font-weight:600;
}
.status.pending { color:#ffc107; font-weight:600; }
.status.shipped { color:#28a745; font-weight:600; }
.status.cancelled { color:#dc3545; font-weight:600; }

/* Animations */
@keyframes fadeIn {
    0% { opacity:0; transform: translateY(-10px);}
    100% { opacity:1; transform: translateY(0);}
}
</style>
