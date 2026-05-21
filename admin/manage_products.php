
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../db.php';

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $db->prepare("
    DELETE FROM products
    WHERE id = ?
    ");

    $stmt->execute([$id]);
    header("Location: manage_products.php");
    exit;
}

$products = $db->query("
SELECT * FROM products
");
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Produkte verwalten</title>
    <link rel="stylesheet" href="../style2.css">
</head>
<body>
    <header>
        <div class="logo">Darkshop Admin</div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="../index.php">Shop</a>
        </nav>
    </header>   
    <div class="container">
        <h1 class="products-title">Produkte verwalten</h1>
        <div class="products-grid">
            <?php foreach($products as $product): ?>
                <div class="product">
                    <img src="../<?= $product['image'] ?>">
                    <h2>
                        <?= $product['name'] ?>
                    </h2>
                    <p>
                        <?= $product['description'] ?>
                    </p>
                    <div class="price">
                        <?= $product['price'] ?> €
                    </div>

                    <div class="admin-buttons">
                        <a href="edit_product.php?id=<?= $product['id'] ?>">
                            <button class="btn-edit">
                                Bearbeiten
                            </button>
                        </a>
                        <a href="delete_products.php?id=<?= $product['id'] ?>">
                            <button style="background:#dc2626;">
                                Löschen
                            </button>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
