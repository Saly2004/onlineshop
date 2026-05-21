<?php
session_start();
include 'db.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach($cart as $item) {
    $total += $item['price'];
}

if(isset($_POST['pay'])) {
    $stmt = $db->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user']['id'] ?? 0, $total]);
    $order_id = $db->lastInsertId();

    foreach($cart as $item) {
        $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, name, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['id'], $item['name'], $item['price']]);
    }

    $stmt = $db->prepare("INSERT INTO payments (order_id, amount, method, status) VALUES (?, ?, 'PayPal', 'completed')");
    $stmt->execute([$order_id, $total]);

    $_SESSION['cart'] = [];
    header("Location: danke.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Zahlung</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <header>
        <div class="logo">Darkshop</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Produkte</a>
            <a href="cart.php">Warenkorb</a>
            <a href="login.php">Login</a>
        </nav>
    </header>
    <div class="container">
        <form method="POST" style="margin-top: 60px;">
            <h1 style="margin-bottom: 30px; font-size: 42px;">Zahlung</h1>

            <div style="background:#111827; padding:25px; border-radius:16px; margin-bottom:25px;">
                <h2 style="margin-bottom:20px;">Zahlung mit PayPal</h2>
                <div style="background:#003087; padding:20px; border-radius:12px; margin-bottom:20px; text-align:center;">
                    <p style="font-size:32px; font-weight:bold; color:white;">
                        Pay<span style="color:#009cde;">Pal</span>
                    </p>
                </div>
                <input type="email" placeholder="PayPal E-Mail Adresse" required>
                <input type="password" placeholder="PayPal Passwort" required>
            </div>
            <div style="background:#111827; padding:20px; border-radius:16px; margin-bottom:25px;">
                <h2 style="margin-bottom:15px;">Bestellübersicht</h2>
                <?php foreach($cart as $item): ?>
                <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                    <span><?= $item['name'] ?></span>
                    <span><?= $item['price'] ?></span>
                </div>
                <?php endforeach; ?>
                <hr style="border-color:#1f2937; margin:15px 0;">
                <div style="display:flex; justify-content:space-between; font-size:22px; font-weight:bold;">
                    <span>Gesamt:</span>
                    <span style="color:#9333ea;"><?= $total ?> €</span>
                </div>
            </div>
            <div style="background:#0f2a1a; border:1px solid #166534; padding:15px; border-radius:12px; margin-bottom:25px;">
                <p style="color:#4ade80;">🔒 Sichere Zahlung durch SSL-Verschlüsselung</p>
            </div>
            <button name="pay" style="width:100%; font-size:22px; padding:20px; background:#003087;">
                Jetzt mit PayPal bezahlen - <?= $total ?> €
            </button>
    </div>
</body>
</html>