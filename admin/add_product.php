<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../db.php';

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $image = $_POST['image'];
    $stmt = $db->prepare("
    INSERT INTO products(name, description, price, category_id, image)
    VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $name,
        $description, 
        $price,
        $category_id,
        $image,
    ]);

    echo "Produkt hinzugefügt!";
}

$categories = $db->query("
SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Produkt hinzufügen</title>
    <link rel="stylesheet" href="../style2.css">
</head>
<body>
    <header>
        <div class="logo">Darkshop</div>
    </header>

    <div class="container">
        <h1 class="products-title">Produkt hinzufügen</h1>
        <form method="POST">
            <input type="text" name="name" placeholder="Produktname" required>
            <textarea name="description" placeholder="Beschreibung" required></textarea>
            <input type="number" name="price" placeholder="Preis" required>
            <input type="text" name="image" placeholder="images/laptop.png" required>

            <select name="category_id" required style="width:100%; padding:16px; margin-bottom:20px; background:#1f2937; color:white; border-radius:16px; border:1px solid #1f2937; font-size:18px">

            <?php foreach($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>">
                <?= $cat['name'] ?>
            </option>
            <?php endforeach; ?>
            </select>
            <button name="add">Produkt speichern</button>
        </form>
    </div>
</body>
</html>