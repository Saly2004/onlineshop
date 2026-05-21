<?php

session_start();
$cart = $_SESSION['cart'] ?? [];
$total = 0;

if(isset($_GET['remove'])) {
    $index = (int)$_GET['remove'];
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>

<link rel="stylesheet" href="style2.css">

</head>

<body>
    <header>
    <div class="logo">Darkshop</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Produkte</a>
        <a href="cart.php">Warenkorb</a>

    </nav>

    </header>

    <div class="container">
    <h1 style="margin-top: 30px; margin-bottom: 30px;">
    Warenkorb
    </h1>
    <?php foreach($cart as $index => $item): ?>
        <div class="product" style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <h2><?= $item['name'] ?></h2>
                <p><?= $item['price'] ?></p>
            </div>
            <a href="cart.php?remove=<?= $index ?>">
                <button style="background:#dc2626;">Entfernen</button>
            </a>
        </div>
        <?php $total += $item['price']; endforeach; ?>
        <br>
        <a href="checkout.php">
            <button>Zur Kasse</button>
        </a>
    </div>
</body>
</html>