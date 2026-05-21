<?php
session_start();
include 'db.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach($cart as $item) {
    $total += $item['price'];
}

if(isset($_POST['checkout'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $stmt = $db->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
    $stmt->execute([
        $_SESSION['user']['id'] ?? 0,
        $total
    ]);

    $_SESSION['cart'] = [];
    header("Location: danke.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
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
            <h1 style="margin-bottom: 30px; font-size: 42px;">Checkout</h1>
            <input type="text" name="name" placeholder="Vollständiger Name" required>
            <input type="email" name="email" placeholder="E-mail Adresse" required>
            <input type="text" name="address" placeholder="Lieferadresse" required>
            <div style="background:#111827; padding:20px; border-radius:16px; margin-bottom:20px;">
                <h2 style="margin-bottom:15px;">Bestellübersicht</h2>
                <?php foreach($cart as $item): ?>
                <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                    <span><?= $item['name'] ?></span>
                    <span><?= $item['price'] ?> €</span>
                </div>
                <?php endforeach; ?>
                <hr style="border-color:#1f2937; margin:15px 0;">
                <div style="display:flex; justify-content:space-between; font-size:22px; font-weight:bold;">
                    <span>Gesamt:</span>
                    <span style="color:#9333ea;"><?= $total ?> €</span>
                </div>
            </div>
            <button type="button" onclick="window.location='payment.php'" style="width:100%;">Zur Zahlung</button>
            </form>
    </div>
</body>
</html>