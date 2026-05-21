<?php
session_start();
include 'db.php';

$error = '';

if(isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $exists = $stmt->fetch();

    if($exists) {
        $error = 'Benutzername bereits vergeben!';
     } else {
        $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $password]);
        $_SESSION['user'] = ['username' => $username, 'role' => 'customer'];
        header("Location: index.php");
        exit;
     }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Regestrieren</title>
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
    <form method="POST" style="margin-top: 60px;">
        <h1 style="margin-bottom: 30px; font-size: 42px;">Registrieren</h1>
        <?php if($error): ?>
            <p style="color: red; margin-bottom: 20px;"><?= $error ?></p>
        <?php endif; ?>
        <input type="text" name="username" placeholder="Benutzername" required>
        <input type="password" name="password" placeholder="Passwort" required>
        <input type="password" name="password2" placeholder="Passwort wiederholen">
        <button name="register" style="width: 100%;">Regestrieren</button>
        <p style="margin-top: 20px; color: #9ca3af;">
            Schon ein Konto?
            <a href="login.php" style="color: #9333ea;">Anmelden</a>
        </p>
    </form>
</div>
</body>
</html>