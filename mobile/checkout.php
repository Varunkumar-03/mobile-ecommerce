<?php 
require_once 'includes/header.php'; 

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please login to checkout.";
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

if (empty($_SESSION['cart'])) {
    echo "<script>window.location.href='shop.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $total = 0;
    
    foreach ($_SESSION['cart'] as $id => $item) {
        if (is_array($item)) {
            $total += $item['price'] * $item['qty'];
        } else {
            $quantity = $item;
            $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $total += $stmt->fetchColumn() * $quantity;
        }
    }
    
    $address = $_POST['shipping_address'] ?? '';
    $pincode = $_POST['pincode'] ?? '';
    $mobile = $_POST['mobile_number'] ?? '';
    
    $stmt = $pdo->prepare("INSERT INTO orders (customer_id, total_price, status, shipping_address, pincode, mobile_number) VALUES (?, ?, 'pending', ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $total, $address, $pincode, $mobile]);
    $order_id = $pdo->lastInsertId();
    
    foreach ($_SESSION['cart'] as $id => $item) {
        if (is_array($item)) {
            $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, custom_image, custom_desc) VALUES (?, NULL, ?, ?, ?, ?)");
            $item_stmt->execute([$order_id, $item['qty'], $item['price'], $item['image'], $item['desc']]);
        } else {
            $quantity = $item;
            $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $price = $stmt->fetchColumn();
            
            $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $item_stmt->execute([$order_id, $id, $quantity, $price]);
            
            // Decrement physical stock
            $stock_stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stock_stmt->execute([$quantity, $id]);
        }
    }
    
    $_SESSION['cart'] = [];
    $_SESSION['success'] = "Order placed successfully! Order ID: #$order_id";
    echo "<script>window.location.href='customer-dashboard.php';</script>";
    exit;
}
?>

<div class="container animate-on-scroll" style="max-width: 600px;">
    <div class="glass-card">
        <h1 style="text-align: center; margin-bottom: 2rem;">Checkout</h1>
        <p style="text-align: center; color: var(--text-secondary); margin-bottom: 2rem;">Review your order and simulate payment.</p>
        
        <form action="" method="POST">
            <div class="form-group">
                <label>Shipping Flat / Address Area</label>
                <textarea name="shipping_address" class="form-control" placeholder="123 Example Street, City, State" required></textarea>
            </div>
            <div class="d-flex" style="gap:1rem;">
                <div class="form-group" style="flex: 1;">
                    <label>Pincode</label>
                    <input type="text" name="pincode" class="form-control" placeholder="123456" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Mobile Number</label>
                    <input type="text" name="mobile_number" class="form-control" placeholder="+91..." required>
                </div>
            </div>
            <div class="form-group">
                <label>Card Number (Dummy)</label>
                <input type="text" class="form-control" placeholder="**** **** **** ****" required>
            </div>
            <div class="d-flex" style="gap:1rem;">
                <div class="form-group" style="flex: 1;">
                    <label>Expiry</label>
                    <input type="text" class="form-control" placeholder="MM/YY" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>CVV</label>
                    <input type="text" class="form-control" placeholder="***" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Pay & Place Order</button>
        </form>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
