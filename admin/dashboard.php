<?php
include '../db.php';

$products = $db->query("
SELECT COUNT(*) as total
FROM products
")->fetch();

$users = $db->query("
SELECT COUNT(*) as total
FROM users
")->fetch();

$categories = $db->query("
SELECT COUNT(*) as total
FROM categories
")->fetch();

$orders = $db->query("
SELECT COUNT(*) as total
FROM orders
")->fetch();

?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../style2.css">
</head>
<body>
    <header>
        <div class="logo">Darkshop Admin</div>
        <nav>
            <a href="../index.php">Shop</a>
            <a href="add_product.php">Produkt hinzufügen</a>
            <a href="manage_categories.php">Kategorien verwalten</a>
        </nav>
</header>

<div class="dashboard">
    <h1 class="dashboard-title">Dashboard</h1>
    <div class="dashboard-grid">
        <div class="dashboard-card">
            <h2>Produkte</h2>
            <div class="dashboard-number">
                <?= $products['total'] ?>
            </div>
        </div>
        <div class="dashboard-card">
            <h2>Benutzer</h2>
            <div class="dashboard-number">
                <?= $users['total'] ?>
            </div>
        </div>
        <div class="dashboard-card">
            <h2>Kategorien</h2>
            <div class="dashboard-number">
                <?= $categories['total'] ?>
            </div>
        </div>
        <div class="dashboard-card">
            <h2>Bestellungen</h2>
            <div class="dashboard-number">
                <?= $orders['total'] ?>
            </div>
        </div>
        <div style="margin-bottom:40px;">
            <a href="add_product.php">
                <button>Produkt hinzufügen</button>
            </a>
            <a href="manage_products.php">
                <button style="margin-bottom:40px; ">
                    Produkte verwalten
                </button>
            </a>
        </div>
    </div>
</div>
    
</body>
</html>