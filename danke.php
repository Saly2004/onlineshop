<?php session_start(); ?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Danke!</title>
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
    <div class="container" style="text-align:center; margin-top:100px;">
        <h1 style="font-size:52px; margin-bottom:20px;">Vielen Dank!🎉</h1>
        <p style="color:#9ca3af; font-size:20px; margin-bottom:40px;">Deine Bestellung wurde erfolgreich aufgegeben!</p>
        <a href="products.php">
            <button>Weiter shoppen</button>
        </a>
    </div>
</body>
</html>