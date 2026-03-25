<?php
session_start();
include 'includes/header.php';

$cart = $_SESSION['cart'] ?? [];

// Handle removal
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])){
    $index = intval($_POST['remove']);
    if(isset($cart[$index])){
        unset($cart[$index]);
        $_SESSION['cart'] = array_values($cart);
        $cart = $_SESSION['cart'];
    }
}

// Handle checkout selected
$cart_message = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout_items'])){
    $selected_indexes = $_POST['checkout_items'];
    if(!empty($selected_indexes)){
        $_SESSION['checkout_items'] = array_map(fn($i) => $cart[$i], $selected_indexes);
        header("Location: checkout.php");
        exit;
    } else {
        $cart_message = "No items selected for checkout.";
    }
}
?>

<div class="cart-container">
    <h2>Your Cart</h2>
    <?php if(empty($cart)): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <?php if($cart_message): ?>
            <p style="color:red; font-weight:600;"><?= $cart_message ?></p>
        <?php endif; ?>

        <!-- CHECKOUT FORM -->
        <form method="POST" id="checkout-form">
            <?php $total = 0; ?>
            <?php foreach($cart as $index => $item): ?>
                <div class="cart-item">
                    <input type="checkbox" name="checkout_items[]" value="<?= $index ?>" class="checkbox-select" data-price="159" checked>

                    <div class="wallet-preview-small">
                        <?php
                        $svg_file = 'assets/images/wallet_base'.$item['wallet_id'].'.svg';
                        if(file_exists($svg_file)){
                            include($svg_file);
                        } else { echo '<p>SVG not found</p>'; }
                        ?>
                        <p class="wallet-name-preview" style="font-family:<?= htmlspecialchars($item['font']) ?>; font-size:12px;"><?= htmlspecialchars($item['name']) ?></p>
                        <div class="color-bars">
                            <span style="background:<?= $item['leather'] ?>;"></span>
                            <span style="background:<?= $item['lining'] ?>;"></span>
                            <span style="background:<?= $item['stitch'] ?>;"></span>
                            <span style="background:<?= $item['elastic'] ?>;"></span>
                        </div>
                    </div>

                    <!-- REMOVE FORM -->
                    <div class="cart-details">
                        <p><strong>Price:</strong> PHP 159</p>
                        <form method="POST" style="display:inline;">
                            <button type="submit" name="remove" value="<?= $index ?>" class="remove-btn">Remove</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="total">Total: PHP <span id="total"><?= 159 * count($cart) ?></span></div>
            <button type="submit" class="checkout-btn">Proceed to Checkout Selected</button>
        </form>
    <?php endif; ?>
</div>
