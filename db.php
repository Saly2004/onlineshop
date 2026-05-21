<?php
$path = __DIR__ . '/database/shop.db';
$db = new PDO('sqlite:'. $path);

$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

