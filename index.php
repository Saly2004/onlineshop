<?php
include 'db.php';
$categories = $db->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Darkshop</title>

    <link rel="stylesheet" href="style2.css?v=2">

</head>

<body>
    <header>
        <div class= "logo">Darkshop </div>

        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Produkte</a>
            <a href="categories.php">Kategorien</a>
            <a href="cart.php">Warenkorb</a>
            <a href="login.php">Login</a>
        </nav>
    </header>

    <div class="container">
    <div class="hero">
        <div class="hero-left">
            <h1>Entdecke moderne Produkte</h1>
            <p>Moderne Technologien für Ihr Zuhause und Ihr Wohlbefinden.</p>
            <button onclick="window.location='products.php'">
                Jetzt shoppen
            </button>
        </div>
        <div class="hero-right">
        <img src="images/laptop.png" alt="Laptop">
        </div>
    </div>

    <h1 class="products-title">Unsere Kategorien</h1>
    <div class="categories-grid">
        <?php foreach($categories as $cat): ?>
            <a href="category.php?id=<?= $cat['id'] ?>" class="category-card">
                <h3><?= $cat['name'] ?></h3>
            </a>
            <?php endforeach; ?>
    </div>
</div>
</div>
</div>
</body>
</html>