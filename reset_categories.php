<?php

include 'db.php';

$db->exec("
DELETE FROM categories
");

echo "Alle Kategorien gelöscht";
?>
