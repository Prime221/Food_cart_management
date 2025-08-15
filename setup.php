<?php
include 'config.php';

// Create users table
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)");

// Create menu table
$conn->query("CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    image VARCHAR(255) NOT NULL
)");

// Create orders table
$conn->query("CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    food_id INT NOT NULL,
    quantity INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (food_id) REFERENCES menu(id)
)");

$menu_items = [
    ['name' => 'Crispy Korean BBQ Chicken Wings', 'price' => 120, 'category' => 'Starters', 'image' => 'Crispy-Korean-BBQ-Chicken-Wings_7073-660x992.jpg'],
    ['name' => 'Fish Finger', 'price' => 140, 'category' => 'Starters', 'image' => 'fish-finger.jpg'],
    ['name' => 'Nachos', 'price' => 100, 'category' => 'Starters', 'image' => 'Nachos.jpg'],
    ['name' => 'Potato Wedges', 'price' => 80, 'category' => 'Starters', 'image' => 'potato-wedges.jpg'],
    ['name' => 'Regular Rice Bowl', 'price' => 140, 'category' => 'Main Courses', 'image' => 'RiceBowl.jpg'],
    ['name' => 'Set Menu 1', 'price' => 200, 'category' => 'Main Courses', 'image' => 'SetMenu1.jpg'],
    ['name' => 'Set Menu 2', 'price' => 280, 'category' => 'Main Courses', 'image' => 'SetMenu2.avif'],
    ['name' => 'Set Menu 3', 'price' => 350, 'category' => 'Main Courses', 'image' => 'SetMenu3.jpg'],
    ['name' => 'Chicken Chow Mein', 'price' => 180, 'category' => 'Main Courses', 'image' => 'ChickenChowMein.jpg'],
    ['name' => 'Beef Chow Mein', 'price' => 250, 'category' => 'Main Courses', 'image' => 'BeefChowMein.webp'],
    ['name' => 'Chicken Steak', 'price' => 450, 'category' => 'Main Courses', 'image' => 'ChickenSteak.jpg'],
    ['name' => 'Beef Steak', 'price' => 550, 'category' => 'Main Courses', 'image' => 'BeefSteak.jpg'],
    ['name' => 'Soft Drinks', 'price' => 50, 'category' => 'Drinks', 'image' => 'SoftDrinks.jpg'],
    ['name' => 'Mint Lemonade', 'price' => 100, 'category' => 'Drinks', 'image' => 'MintLemonade.jpg'],
    ['name' => 'Cold Coffee', 'price' => 180, 'category' => 'Drinks', 'image' => 'ColdCoffee.webp'],
    ['name' => 'Lassi', 'price' => 140, 'category' => 'Drinks', 'image' => 'Lassi.webp'],
    ['name' => 'Mineral Water', 'price' => 20, 'category' => 'Drinks', 'image' => 'Water.jpg'],
];

foreach ($menu_items as $item) {
    $stmt = $conn->prepare("INSERT INTO menu (name, price, category, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $item['name'], $item['price'], $item['category'], $item['image']);
    $stmt->execute();
    $stmt->close();
}

echo "Database setup completed!";
?>
