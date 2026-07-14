<?php
// Note: This script is included by config.php using require_once when the DB does not exist.
// $pdo is already established in config.php

// Users table
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    role TEXT NOT NULL DEFAULT 'customer', -- 'admin' or 'customer'
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL
)");

// Products table
$pdo->exec("CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    description TEXT,
    price REAL NOT NULL,
    image_url TEXT,
    stock INTEGER DEFAULT 0,
    category TEXT DEFAULT 'regular', -- 'regular' or 'custom'
    return_policy TEXT DEFAULT NULL,
    replacement_policy TEXT DEFAULT NULL,
    warranty_policy TEXT DEFAULT NULL
)");

// Custom requests table
$pdo->exec("CREATE TABLE IF NOT EXISTS custom_requests (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_id INTEGER NOT NULL,
    phone_model TEXT NOT NULL,
    description TEXT NOT NULL,
    image_url TEXT,
    status TEXT NOT NULL DEFAULT 'pending', -- 'pending', 'approved', 'rejected', 'completed'
    price_quote REAL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(customer_id) REFERENCES users(id)
)");

// Orders table
$pdo->exec("CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_id INTEGER NOT NULL,
    total_price REAL NOT NULL,
    status TEXT NOT NULL DEFAULT 'pending', -- 'pending', 'processing', 'completed', 'cancelled'
    shipping_address TEXT,
    pincode TEXT,
    mobile_number TEXT,
    is_custom INTEGER DEFAULT 0, -- 0 for normal, 1 for custom checkout
    custom_request_id INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(customer_id) REFERENCES users(id),
    FOREIGN KEY(custom_request_id) REFERENCES custom_requests(id)
)");

// Order Items table
$pdo->exec("CREATE TABLE IF NOT EXISTS order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    product_id INTEGER,
    quantity INTEGER NOT NULL,
    price REAL NOT NULL,
    custom_image TEXT,
    custom_desc TEXT,
    FOREIGN KEY(order_id) REFERENCES orders(id),
    FOREIGN KEY(product_id) REFERENCES products(id)
)");

// Insert default admin if not exists
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'admin'");
$stmt->execute();
if ($stmt->fetchColumn() == 0) {
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT INTO users (role, name, email, password) VALUES ('admin', 'System Admin', 'admin@mobilecases.com', '$password')");
}

// Insert dummy products if not exists
$stmt = $pdo->prepare("SELECT COUNT(*) FROM products");
$stmt->execute();
if ($stmt->fetchColumn() == 0) {
    $pdo->exec("INSERT INTO products (name, description, price, image_url, stock, category) VALUES 
        ('iPhone 15 Pro Clear Case', 'Ultra clear military grade drop tested case.', 1499, 'https://images.unsplash.com/photo-1621330396167-a414f0430fae?auto=format&fit=crop&q=80&w=600', 50, 'regular'),
        ('Samsung Galaxy S24 Ultra Leather', 'Premium faux leather cover with card slot.', 2499, 'https://images.unsplash.com/photo-1610945404516-7d04f20ec6cb?auto=format&fit=crop&q=80&w=600', 0, 'regular'),
        ('Google Pixel 8 Silicone Case', 'Soft touch silicone case in vibrant colors.', 1850, 'https://images.unsplash.com/photo-1601593346740-9256127bcfeb?auto=format&fit=crop&q=80&w=600', 20, 'regular'),
        ('Custom Pet Portrait Case', 'Upload your pet and we paint it on your case! Truly customizable design.', 2999, 'https://images.unsplash.com/photo-1541344409395-5db4f3fce9c4?auto=format&fit=crop&q=80&w=600', 100, 'custom')
    ");
}
?>
