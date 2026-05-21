<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'db.php';

$db->exec("DROP TABLE IF EXISTS products");
$db->exec("DROP TABLE IF EXISTS users");
$db->exec("DROP TABLE IF EXISTS orders");
$db->exec("DROP TABLE IF EXISTS categories");


$db->exec("
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    password TEXT NOT NULL,
    role TEXT DEFAULT 'customer'
)
");

$db->exec("CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL
)");

$db->exec("
CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT,
    price REAL,
    image TEXT,
    category_id Integer
)
");

$db->exec("
CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    total REAL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)
");

$db->exec("
CREATE TABLE order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER,
    product_id INTEGER,
    name TEXT,
    price REAL,
    quantity INTEGER DEFAULT 1
)
");

$db->exec("
CREATE TABLE payments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER,
    amount REAL,
    method TEX DEFAULT 'PayPal',
    status TEXT DEFAULT 'completed',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)
");

$db->exec("INSERT INTO categories (name) VALUES
('Moderne Haushaltsgeräte'),
('Laptops'),
('Kopfhörer'),
('Handys'),
('Smartwatches')
");

$db->exec("
INSERT INTO products (name, description, price, image, category_id) VALUES
('Kaffeemaschine Pro20', 'Moderne Kaffeemaschine mit Timer', 159.99, 'images/kaffeemaschine.png', 1),
('Staubsauger Dyson', 'Leiser Staubsauger mit starker Saugkraft', 199.99, 'images/staubsauger.png', 1),
('Mikrowelle Bosch 800W', 'Kompakte Mikrowellw mit 800 Watt', 99.99, 'images/mikrowelle.png', 1),
('Laptop Samsung Pro', 'Moderner Laptop mit Dark Mode Design', 999.99, 'images/laptop samsung.png', 2),
('Macbook Air', 'Leichtes MacBook mit M2 Chip', 1299.99, 'images/macbook.png', 2),
('Gaming Laptop', 'Leistungsstarker Gaming Laptop', 1499.99, 'images/gaming.png', 2),
('Smartphone Vivo X', 'Neuste Smartphone mit großem Display', 699.99, 'images/vivophone.png', 4),
('iPhone 15', 'Apple iPhone mit 48MP Kamera', 999.99, 'images/iphone.png', 4),
('Samsung Galaxy', 'Samsung Smartphone mit großem Display', 799.99, 'images/samsung.png', 4),
('Kopfhörer Beats', 'Bluetooth Kopfhörer mit Noise Cancelling', 199.99, 'images/beats.png', 3),
('Sony WH-1000XM5', 'Premium Noise Cancelling Kopfhörer', 299.99, 'images/sony.png', 3),
('AirPods Pro', 'Apple AirPods mit Active Noise Cancelling', 199.99, 'images/airpods.png', 3),
('Smartwatch M4', 'Smartwatch mit Gesundheitsmonitoring', 299.99, 'images/applewatch.png', 5),
('Apple Watch Series 9', 'Apple Watch mit Blutsauerstoff Sensor', 399.99, 'images/applewatch2.png', 5),
('Samsung Galaxy Watch', 'Samsung Smartwatch mit langer Akkulaufzeit', 249.99, 'images/samsungwatch.png', 5)

");

echo 'Datenbank erfolgreich erstellt!!';

?>