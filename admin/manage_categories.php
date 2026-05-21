<?php
include '../db.php';

if(isset($_POST['add'])) {
    $name = $_POST['name'];
    $stmt = $db->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->execute([$name]);
    header("Location: manage_categories.php");
    exit;
}

if(isset($_POST['edit'])) {
    $id = $_POST['id'];
    $name = $_POST['name_edit'];
    $stmt = $db->prepare("UPDATE categories SET name = ? WHERE id = ?");
    $stmt->execute([$name, $id]);
    header("Location: manage_categories.php");
    exit;
}

$categories = $db->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Kategorien verwalten</title>
    <link rel="stylesheet" href="../style2.css">
</head>
<body>
    <header>
        <div class="logo">Darkshop Admin</div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_categories">Kategorien</a>
            <a href="../index.php">Shop</a>
        </nav>
    </header>
    <div class="container">
        <h1 class="products-title">Kategorien verwalten</h1>
        <form method="POST" style="margin-bottom: 40px;">
            <h2 style="margin-bottom:29px;">Neue Kategorie hinzufügen</h2>
            <input type="text" name="name" placeholder="Kategoriename" required>
            <button name="add">Kategorie hinzufügen</button>
        </form>
        <h2 style="margin-bottom:20px;">Bestehende Kategorien</h2>
        <div style="display:grid; grid-template-columns: repeat(2, 1fr)); gap:15px; margin-bottom:40px;">
            <?php foreach($categories as $cat): ?>
                <div class="category-card-admin">
                    <h2 style="margin-bottom: 20px;"><?= $cat['name'] ?></h2>
                    <form method="POST" style="margin-bottom:15px;">
                        <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                        <input type="text" name="name_edit" value="<?= $cat['name'] ?>" required>
                        <button name="edit">Speichern</button>
                    </form>
                    <a href="manage_categories.php?delete=<? $cat['id'] ?>">
                        <button style="background:#dc2626; width:100%;">Löschen</button>
                    </a>
                </div>
                <?php endforeach; ?>
        </div>
    </div>
</body>
</html>