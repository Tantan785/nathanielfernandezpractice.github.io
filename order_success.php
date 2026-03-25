<?php
require_once 'includes/functions.php';
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

if(!isset($_GET['order_id'])){
    header("Location: dashboard.php");
    exit;
}

$order_id = $_GET['order_id'];
$stmt = $conn->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT oi.*, w.name as wallet_name, wc.name as color_name, wf.name as font_name
                        FROM order_items oi
                        JOIN wallet_base w ON oi.wallet_id=w.id
                        JOIN wallet_colors wc ON oi.color_id=wc.id
                        JOIN wallet_fonts wf ON oi.font_id=wf.id
                        WHERE oi.order_id=?");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="order-success-container">
    <h2>Thank you! Your order has been placed.</h2>
    <h3>Order Summary (Order #<?= $order['id'] ?>)</h3>

    <table>
        <thead>
            <tr>
                <th>Wallet</th>
                <th>Color</th>
                <th>Font</th>
                <th>Engraving</th>
                <th>Qty</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($order_items as $item): ?>
            <tr>
                <td><?= $item['wallet_name'] ?></td>
                <td><?= $item['color_name'] ?></td>
                <td><?= $item['font_name'] ?></td>
                <td><?= htmlspecialchars($item['engraving']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>₱<?= number_format($item['price'] * $item['quantity'],2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>Delivery Fee: ₱<?= number_format($order['delivery_fee'],2) ?></p>
    <p><strong>Total Paid: ₱<?= number_format($order['total'],2) ?></strong></p>
</div>

</main>
</body>
</html>
