<?php
require_once 'config.php';

try {
    $pdo->exec("ALTER TABLE products ADD COLUMN return_policy TEXT DEFAULT NULL");
    $pdo->exec("ALTER TABLE products ADD COLUMN replacement_policy TEXT DEFAULT NULL");
    $pdo->exec("ALTER TABLE products ADD COLUMN warranty_policy TEXT DEFAULT NULL");
    echo "Database updated successfully!\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'duplicate column name') !== false) {
        echo "Columns already exist.\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
?>
