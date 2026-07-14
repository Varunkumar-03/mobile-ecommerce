<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$db_dir = __DIR__ . '/data';
if (!is_dir($db_dir)) {
    mkdir($db_dir, 0777, true);
}
$db_path = $db_dir . '/database.sqlite';
$needs_init = !file_exists($db_path);

try {
    $pdo = new PDO('sqlite:' . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    if ($needs_init) {
        require_once __DIR__ . '/init_db.php';
    } else {
        // Automatically patch DB if it exists but lacks the new category field
        $patches = [
            "ALTER TABLE products ADD COLUMN category TEXT DEFAULT 'regular'",
            "ALTER TABLE orders ADD COLUMN shipping_address TEXT",
            "ALTER TABLE orders ADD COLUMN pincode TEXT",
            "ALTER TABLE orders ADD COLUMN mobile_number TEXT",
            "ALTER TABLE order_items ADD COLUMN custom_image TEXT",
            "ALTER TABLE order_items ADD COLUMN custom_desc TEXT",
            "ALTER TABLE products ADD COLUMN return_policy TEXT DEFAULT NULL",
            "ALTER TABLE products ADD COLUMN replacement_policy TEXT DEFAULT NULL",
            "ALTER TABLE products ADD COLUMN warranty_policy TEXT DEFAULT NULL"
        ];
        foreach ($patches as $sql) {
            try { $pdo->exec($sql); } catch (PDOException $e) { /* ignore duplicate column */ }
        }
    }
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
