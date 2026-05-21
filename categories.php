<?php

include 'db.php';

$categories = $db->query("
SELECT * FROM categories
");

?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Kategorien</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <header>
        <div class="logo">Darkshop</div>
        <nav>
            <a href="index.php">Home</a>        
            <a href="products.php">Produkte</a>
            <a href="categories.php">Kategorien</a>
        </nav>
    </header>

<div class="container">
    <h1 class="products-title">
        Kategorien
    </h1>
<div class="products-grid">

<?php foreach($categories as $cat): ?>
    <div class="product">
        <h2>
            <?= $cat['name'] ?>
        </h2>

        <br>

        <a href="category.php?id=<?= $cat['id']?>">
            <button>
                Anzeigen
            </button>
        </a>
    </div>

    <?php endforeach; ?>
</div>
</div>
</body>
</html>