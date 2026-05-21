<?php

session_start();

include 'db.php';

$id = $_GET['id'];

$stmt = $db->prepare("
SELECT * FROM products
WHERE id = ?
");

$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['cart'])){
    $_SESSION['cart'][] = [
        'id' => $product['id'],
        'name' => $product['name'],
        'price' => $product['price'],
        'image' => $product['image']
    ];
    header("Location: cart.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title><?= $product['name'] ?></title>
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
    <div class="product-detail">
        <img src="<?= $product['image']?>" class="product-detail-img">
        <div class="product-detail-info">
            <h1><?= $product['name'] ?></h1>                        
            <p><?= $product['description'] ?></p>
            <div class="price"><?= $product['price'] ?> €</div>
            <form method="POST">
                <button name="cart">In der Warenkorb</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
