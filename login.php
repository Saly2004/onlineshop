<?php
session_start();
include 'db.php';

$error = '';

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header("Location: index.php");
        exit;
    } else {
        $error = 'Benutzername oder Passwort falsch!';
    }
}
?>

<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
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
    <form method="POST" style="margin-top: 60px">
        <h1 style="margin-bottom: 30px; font-size: 42px;">Anmelden</h1>
        <?php if($error): ?>
            <p style="color: red; margin-bottom: 20px;"><?= $error ?></p>
        <?php endif; ?>
        <input type="text" name="username" placeholder="Benutzername" required>
        <input type="password" name="password" placeholder="Passwort" required>
        <button name="login" style="width: 100%;">Anmelden</button>
        <p style="margin-top: 20px; color: #9ca3af">
            Noch kein Konto?
            <a href="register.php" style="color: #9333ea;">Regestrieren</a>
        </p>
    </form>
</div>
</body>
</html>