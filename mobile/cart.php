<?php require_once 'includes/header.php'; ?>
<div class="container animate-on-scroll">
    <div class="glass-card">
        <h1 style="font-size: 2rem; margin-bottom: 2rem;">Your Cart</h1>
        <?php
        if (empty($_SESSION['cart'])) {
            echo "<p style='color: var(--text-secondary);'>Your cart is empty. <a href='shop.php' style='color: var(--secondary);'>Continue shopping</a></p>";
        } else {
            $total = 0;
            echo "<div class='table-responsive'><table><thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr></thead><tbody>";
            
            foreach ($_SESSION['cart'] as $id => $item) {
                if (is_array($item)) {
                    // Custom Product
                    $subtotal = $item['price'] * $item['qty'];
                    $total += $subtotal;
                    echo "<tr>";
                    echo "<td><div class='d-flex align-center' style='gap:1rem;'><img src='".htmlspecialchars($item['image'])."' style='width:50px; height:50px; border-radius:4px; object-fit:cover;'> <div>" . htmlspecialchars($item['name']) . "<br><small style='color:var(--text-secondary);'>".htmlspecialchars(substr($item['desc'], 0, 30))."...</small></div></div></td>";
                    echo "<td style='font-weight:600;'>₹" . number_format($item['price'], 2) . "</td>";
                    echo "<td>".$item['qty']."</td>";
                    echo "<td style='font-weight:600; color:var(--primary);'>₹" . number_format($subtotal, 2) . "</td>";
                    echo "<td><a href='remove-from-cart.php?id=$id' class='btn btn-danger' style='padding:0.25rem 0.75rem; font-size:0.8rem;'><i class='bx bx-trash'></i> Remove</a></td>";
                    echo "</tr>";
                } else {
                    $quantity = $item;
                    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                    $stmt->execute([$id]);
                    $product = $stmt->fetch();
                    if ($product) {
                        $subtotal = $product['price'] * $quantity;
                        $total += $subtotal;
                        echo "<tr>";
                        echo "<td><div class='d-flex align-center' style='gap:1rem;'><img src='".htmlspecialchars($product['image_url'])."' style='width:50px; height:50px; border-radius:4px; object-fit:cover;'> " . htmlspecialchars($product['name']) . "</div></td>";
                        echo "<td style='font-weight:600;'>₹" . number_format($product['price'], 2) . "</td>";
                        echo "<td>$quantity</td>";
                        echo "<td style='font-weight:600; color:var(--primary);'>₹" . number_format($subtotal, 2) . "</td>";
                        echo "<td><a href='remove-from-cart.php?id=$id' class='btn btn-danger' style='padding:0.25rem 0.75rem; font-size:0.8rem;'><i class='bx bx-trash'></i> Remove</a></td>";
                        echo "</tr>";
                    }
                }
            }
            echo "</tbody></table></div>";
            echo "<div style='text-align: right; margin-top:2rem;'>";
            echo "<h3 style='font-size:1.5rem; margin-bottom:1rem;'>Total: ₹" . number_format($total, 2) . "</h3>";
            echo "<a href='checkout.php' class='btn btn-primary' style='padding:1rem 2rem; font-size:1.1rem;'>Proceed to Checkout <i class='bx bx-right-arrow-alt'></i></a>";
            echo "</div>";
        }
        ?>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
