<?php 

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';
$id = $_GET['id'];

$stmt = $db->prepare("SELECT * FROM products WHERE category_id =?");

$stmt->execute([$id]);
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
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
    <div class="products-grid">
        <?php foreach($products as $product): ?>
        <div class="product">
            <img src="<?= $product['image'] ?>">
            <h2>
                <?= $product['name'] ?>
            </h2>
            <p>
                <?= $product['description'] ?>
            </p>
            <div class="price">
                <?= $product['price'] ?> €
            </div>
            <a href="product.php?id=<?= $product['id'] ?>">
                    <button>Details</button>
            </a>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</body>
</html>