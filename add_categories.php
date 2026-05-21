<?php

include 'db.php';

$categories = [
    'Moderne Haushaltsgeräte',
    'Laptops',
    'Kopfhörer',
    'Handys',
    'Smartwatches',
];

foreach($categories as $cat){
    $stmt = $db->prepare("
    INSERT INTO categories(name)
    VALUES(?)
    ");

    $stmt->execute([$cat]);
}

echo "Kategorien erstellt!";
?>