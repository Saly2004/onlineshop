<?php
include '../db.php';

$id = $_GET['id'];
$stmt = $db->prepare("
SELECT * FROM products
WHERE id = ?
");

$stmt->execute([$id]);
$product = $stmt->fetch();
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $update = $db->prepare("
    UPDATE products
    
    SET
    name = ?,
    description = ?,
    price = ?,
    image = ?
    WHERE id = ?
    ");

    $update->execute([
        $name,
        $description,
        $price,
        $image,
        $id,
    ]);

    header("Location: manage_products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Produkt bearbeiten</title>
    <link rel="stylesheet" href="../style2.css">
</head>
<body>
    <header>
        <div class="logo">Darkshop Admin</div>
    </header>
    <div class="container">
        <h1 class="products-title">Produkt bearbeiten</h1>
        <form method="POST">
            <input type="text" name="name" value="<?= $product['name'] ?>" required>
            <textarea name="description" required><?= $product['description'] ?></textarea>
            <input type="number" name="price" value="<?= $product['price'] ?>" required>
            <input type="text" name="image" value="<?= $product['image'] ?>" required>
            <button name="update">
                speichern
            </button>
        </form>
    </div>
</body>
</html>