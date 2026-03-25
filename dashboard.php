<?php
require_once 'includes/functions.php';
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}

// Fetch all wallet bases
$wallets = getWalletBases();

include 'includes/header.php';
?>

<style>
/* Container */
.wallet-container {
    max-width:1200px;
    margin:60px auto;
    padding:0 20px;
    font-family:'Helvetica Neue', Arial, sans-serif;
}

/* Header text */
h2 {
    text-align:center;
    font-size:36px;
    font-weight:700;
    margin-bottom:10px;
    color:#111;
}

p.subtitle {
    text-align:center;
    color:#666;
    font-size:16px;
    margin-bottom:40px;
}

/* Top button */
.top-btn {
    display:block;
    width:220px;
    margin:0 auto 50px auto;
    text-align:center;
    padding:14px 0;
    border-radius:16px;
    background:#0071e3;
    color:white;
    font-weight:600;
    text-decoration:none;
    transition:all 0.3s ease;
}
.top-btn:hover {
    background:#005bb5;
    transform:scale(1.05);
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

/* Wallet Grid */
.wallet-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(280px,1fr));
    gap:30px;
}

/* Wallet Card */
.wallet-card {
    position:relative;
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(15px);
    border-radius:20px;
    padding:25px 20px;
    text-align:center;
    box-shadow:0 12px 30px rgba(0,0,0,0.08);
    transition:all 0.4s ease;
    cursor:pointer;
    overflow:hidden;
}

.wallet-card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow:0 25px 50px rgba(0,0,0,0.15);
}

.wallet-card::before {
    content:'';
    position:absolute;
    top:0; left:0;
    width:100%; height:100%;
    background: linear-gradient(135deg, #0071e3, #00d4ff);
    opacity:0;
    transition:opacity 0.4s ease;
    border-radius:20px;
    z-index:0;
}

.wallet-card:hover::before {
    opacity:0.08;
}

/* Wallet Image */
.wallet-img {
    width:100%;
    height:200px;
    border-radius:16px;
    margin-bottom:20px;
    background:#f0f0f0;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
    position:relative;
    z-index:1;
}

.wallet-img svg {
    max-width:100%;
    max-height:100%;
}

/* Wallet Info */
.wallet-card h3 {
    font-size:22px;
    font-weight:700;
    margin-bottom:15px;
    position:relative;
    z-index:1;
    color:#111;
}

/* Customize Button */
.wallet-card a {
    display:inline-block;
    padding:12px 28px;
    border-radius:14px;
    background:#0071e3;
    color:white;
    font-weight:600;
    text-decoration:none;
    transition:all 0.3s ease;
    position:relative;
    z-index:1;
}

.wallet-card a:hover {
    background:#005bb5;
    transform:scale(1.05);
    box-shadow:0 12px 25px rgba(0,0,0,0.15);
}

/* Entrance Animation */
.fade-in {
    opacity:0;
    transform:translateY(15px);
    animation:fadeIn 0.8s ease forwards;
}

@keyframes fadeIn {
    to { opacity:1; transform:translateY(0); }
}

/* Responsive */
@media(max-width:768px){
    h2 { font-size:30px; }
    .wallet-card a { padding:10px 22px; }
}
</style>

<main class="wallet-container fade-in">
    <h2>Select & Customize Wallet</h2>
    <p class="subtitle">Choose a wallet base and customize colors, fonts, and more.</p>

    <!-- Top button linking to first wallet (optional) -->
    <?php if(!empty($wallets)): ?>
        <a href="customize.php?wallet_id=<?= $wallets[0]['id'] ?>" class="top-btn">Start Customizing</a>
    <?php endif; ?>

    <div class="wallet-grid">
        <?php foreach($wallets as $index => $w): ?>
        <div class="wallet-card">
            <div class="wallet-img">
                <?php 
                $svgFiles = [
                    'assets/images/wallet_base1.svg',
                    'assets/images/wallet_base2.svg',
                    'assets/images/wallet_base3.svg',
                    'assets/images/wallet_base4.svg',
                    'assets/images/wallet_base5.svg'
                ];
                $fileToInclude = $svgFiles[$index % count($svgFiles)];
                if(file_exists($fileToInclude)){
                    include($fileToInclude);
                } else {
                    echo '<p style="color:red;">SVG not found</p>';
                }
                ?>
            </div>
            <h3><?= htmlspecialchars($w['name']) ?></h3>
            <a href="customize.php?wallet_id=<?= $w['id'] ?>">Customize</a>
        </div>
        <?php endforeach; ?>
    </div>
</main>
