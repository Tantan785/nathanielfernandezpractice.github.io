<?php
require_once 'includes/functions.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

$wallet_id = isset($_GET['wallet_id']) ? intval($_GET['wallet_id']) : 0;

// Use the function from functions.php
$wallet = getWalletById($wallet_id);

if(!$wallet){
    die('<p style="color:red;">Wallet not found. Make sure entries exist in the `wallets` table.</p>');
}

$wallet_base_file = 'assets/images/' . $wallet['base_image'];

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Add to Cart
$cart_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $walletData = [
        'wallet_id' => $_POST['wallet_id'],
        'name' => $_POST['name'],
        'font' => $_POST['font'],
        'leather' => $_POST['leather'],
        'lining' => $_POST['lining'],
        'stitch' => $_POST['stitch'],
        'elastic' => $_POST['elastic']
    ];
    $_SESSION['cart'][] = $walletData;
    $cart_message = 'Wallet added to cart!';
}

// Checkout selected items
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout_selected'])) {
    $selected = $_POST['selected_items'] ?? [];
    if(empty($selected)){
        $cart_message = 'No items selected for checkout.';
    } else {
        $_SESSION['checkout_items'] = array_map(fn($i) => $_SESSION['cart'][$i], $selected);
        header("Location: checkout.php");
        exit;
    }
}

include 'includes/header.php';
?>

<main class="customizer-container">
    <div class="wallet-preview" id="wallet-preview">
        <?php 
        if(file_exists($wallet_base_file)) { 
            include($wallet_base_file); 
        } else { 
            echo '<p style="color:red;">Wallet SVG not found.</p>'; 
        } 
        ?>
        <div class="wallet-name" id="wallet-name"></div>
    </div>

    <div class="customizer-controls">
        <h2>Customize Your Wallet</h2>

        <label>Leather Color</label>
        <input type="color" id="leather-color" value="<?= htmlspecialchars($wallet['leather_color'] ?? '#8B4513') ?>">

        <label>Lining Color</label>
        <input type="color" id="lining-color" value="<?= htmlspecialchars($wallet['lining_color'] ?? '#F5DEB3') ?>">

        <label>Stitch Color</label>
        <input type="color" id="stitch-color" value="<?= htmlspecialchars($wallet['stitch_color'] ?? '#FFFFFF') ?>">

        <label>Elastic Color</label>
        <input type="color" id="elastic-color" value="<?= htmlspecialchars($wallet['elastic_color'] ?? '#000000') ?>">

        <label>Font</label>
        <select id="font-select">
            <?php 
            $fonts = ["Arial","Helvetica","Georgia","Verdana","Courier New","Tahoma","Trebuchet MS","Impact","Lucida Console","Palatino"];
            foreach($fonts as $f) {
                $selected = $wallet['font']==$f?'selected':'';
                echo "<option value=\"$f\" $selected>$f</option>";
            }
            ?>
        </select>

        <label>Custom Name</label>
        <input type="text" id="name-input" placeholder="Enter wallet name" value="<?= htmlspecialchars($wallet['name']) ?>">

        <!-- Add to Cart -->
        <form method="POST" id="cart-form">
            <input type="hidden" name="wallet_id" value="<?= $wallet['id'] ?>">
            <input type="hidden" name="name" id="form-name">
            <input type="hidden" name="font" id="form-font">
            <input type="hidden" name="leather" id="form-leather">
            <input type="hidden" name="lining" id="form-lining">
            <input type="hidden" name="stitch" id="form-stitch">
            <input type="hidden" name="elastic" id="form-elastic">
            <button type="submit" name="add_to_cart" id="add-to-cart">Add to Cart</button>
        </form>

        <?php if($cart_message): ?>
            <div class="cart-message"><?= $cart_message ?></div>
        <?php endif; ?>
    </div>
</main>

<style>
/* --- Container --- */
.customizer-container {
    display: flex;
    flex-wrap: wrap;
    max-width: 1200px;
    margin: 60px auto;
    gap: 40px;
    font-family: 'Helvetica Neue', Arial, sans-serif;
}

/* --- Wallet Preview --- */
.wallet-preview {
    flex: 1;
    min-width: 350px;
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(15px);
    border-radius: 24px;
    padding: 40px 20px;
    text-align: center;
    box-shadow: 0 20px 50px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.wallet-preview:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 60px rgba(0,0,0,0.15);
}
.wallet-preview svg { width: 100%; height: auto; border-radius: 16px; }
.wallet-name {
    position: absolute;
    bottom: 20px;
    right: 20px;
    font-size: 18px;
    font-weight: 700;
    color: #111;
    transition: all 0.3s ease;
}

/* --- Controls --- */
.customizer-controls {
    flex: 1;
    min-width: 350px;
    display: flex;
    flex-direction: column;
    gap: 20px;
}
.customizer-controls h2 {
    font-size: 28px;
    font-weight: 700;
    color: #111;
}
.customizer-controls label {
    font-weight: 600;
    margin-bottom: 5px;
}
.customizer-controls input, .customizer-controls select {
    padding: 14px;
    border-radius: 12px;
    border: 1px solid #ccc;
    font-size: 16px;
    width: 100%;
    transition: all 0.2s ease;
}
.customizer-controls input:focus, .customizer-controls select:focus {
    outline: none;
    border-color: #0071e3;
    box-shadow: 0 0 10px rgba(0,113,227,0.25);
}

/* --- Button --- */
#add-to-cart {
    margin-top: 20px;
    padding: 16px;
    background: #0071e3;
    color: #fff;
    border: none;
    border-radius: 18px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
}
#add-to-cart:hover {
    background: #005bb5;
    transform: scale(1.05);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

/* --- Cart Message --- */
.cart-message {
    color: green;
    font-weight: 600;
    margin-top: 15px;
    font-size: 16px;
}

/* --- Responsive --- */
@media(max-width: 768px){
    .customizer-container { flex-direction: column; }
}
</style>

<script>
const walletPreview = document.getElementById('wallet-preview');
const walletName = document.getElementById('wallet-name');
const leatherColor = document.getElementById('leather-color');
const liningColor = document.getElementById('lining-color');
const stitchColor = document.getElementById('stitch-color');
const elasticColor = document.getElementById('elastic-color');
const fontSelect = document.getElementById('font-select');
const nameInput = document.getElementById('name-input');

// Hidden inputs
const formName = document.getElementById('form-name');
const formFont = document.getElementById('form-font');
const formLeather = document.getElementById('form-leather');
const formLining = document.getElementById('form-lining');
const formStitch = document.getElementById('form-stitch');
const formElastic = document.getElementById('form-elastic');

function updateWallet(){
    walletName.textContent = nameInput.value || 'Default Wallet';
    walletName.style.fontFamily = fontSelect.value;

    walletPreview.querySelectorAll('svg .leather').forEach(el => el.setAttribute('fill', leatherColor.value));
    walletPreview.querySelectorAll('svg .lining').forEach(el => el.setAttribute('fill', liningColor.value));
    walletPreview.querySelectorAll('svg .stitch').forEach(el => el.setAttribute('stroke', stitchColor.value));
    walletPreview.querySelectorAll('svg .elastic').forEach(el => el.setAttribute('fill', elasticColor.value));

    formName.value = nameInput.value;
    formFont.value = fontSelect.value;
    formLeather.value = leatherColor.value;
    formLining.value = liningColor.value;
    formStitch.value = stitchColor.value;
    formElastic.value = elasticColor.value;
}

leatherColor.addEventListener('input', updateWallet);
liningColor.addEventListener('input', updateWallet);
stitchColor.addEventListener('input', updateWallet);
elasticColor.addEventListener('input', updateWallet);
fontSelect.addEventListener('change', updateWallet);
nameInput.addEventListener('input', updateWallet);

updateWallet();
</script>
