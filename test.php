<?php
include 'db.php';
$products = $db->query("SELECT * FROM products");
foreach($products as $p) {
    echo $p['name'] . ' - ' . $p['price'] . '€ <br>';
}
?>
