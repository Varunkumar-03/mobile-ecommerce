<?php require_once 'includes/header.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $id = $_POST['id'] ?? 0;
    
    if ($_POST['action'] == 'update_status') {
        $status = $_POST['status'] ?? 'pending';
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        $_SESSION['success'] = "Order #$id status updated to $status.";
    } elseif ($_POST['action'] == 'delete') {
        $stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = ?");
        $stmt->execute([$id]);
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success'] = "Order #$id deleted.";
    }
    header("Location: orders.php");
    exit;
}
?>

<div class="d-flex justify-between align-center" style="margin-bottom: 2rem;">
    <h1 style="font-size: 2.25rem;">Orders Management</h1>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table>
            <thead><tr><th>Order ID</th><th>Customer</th><th>Amount</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT o.*, u.name as customer_name, u.email FROM orders o JOIN users u ON o.customer_id = u.id ORDER BY o.id DESC");
                while ($row = $stmt->fetch()):
                ?>
                <tr>
                    <td style="font-weight: 600; color: var(--text-secondary);">#<?= $row['id'] ?></td>
                    <td>
                        <div style="font-weight: 600;"><?= htmlspecialchars($row['customer_name']) ?></div>
                        <div style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.5rem;"><?= htmlspecialchars($row['email']) ?></div>
                        <?php if (!empty($row['shipping_address'])): ?>
                        <div style="font-size: 0.8rem; background: #f8fafc; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #e2e8f0; max-width: 300px; margin-bottom: 0.5rem;">
                            <div style="margin-bottom: 0.25rem;"><strong><i class='bx bx-phone'></i> Mobile:</strong> <?= htmlspecialchars($row['mobile_number']) ?></div>
                            <div style="margin-bottom: 0.25rem;"><strong><i class='bx bx-map-pin'></i> Pincode:</strong> <?= htmlspecialchars($row['pincode']) ?></div>
                            <div><strong><i class='bx bx-home'></i> Address:</strong> <?= htmlspecialchars($row['shipping_address']) ?></div>
                        </div>
                        <?php endif; ?>
                        
                        <div style="font-size: 0.8rem; background: #eef2ff; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #c7d2fe; max-width: 300px;">
                            <strong>Items in Order:</strong>
                            <ul style="margin: 0.25rem 0 0 1rem; padding: 0; color: #4338ca;">
                            <?php
                            $stmt_items = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                            $stmt_items->execute([$row['id']]);
                            $items = $stmt_items->fetchAll();
                            foreach($items as $item):
                            ?>
                                <li>
                                    <?= $item['quantity'] ?>x <?= $item['product_id'] ? htmlspecialchars($item['name']) : 'Custom Cover' ?>
                                    <?php if ($item['custom_image']): ?>
                                        <br><a href="../<?= htmlspecialchars($item['custom_image']) ?>" target="_blank" style="color: #ef4444; font-weight: 600;">[View Design Image]</a>
                                        <br><span style="color: #64748b; font-size: 0.75rem;">Note: <?= htmlspecialchars($item['custom_desc'] ?? 'none') ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                            </ul>
                        </div>
                    </td>
                    <td style="font-weight: 600; color: var(--primary);">₹<?= number_format($row['total_price'], 2) ?></td>
                    <td>
                        <form action="" method="POST" style="display:flex; gap: 0.5rem; align-items: center;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <select name="status" class="form-control" style="padding: 0.5rem; font-size: 0.85rem; width: 120px;">
                                <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="processing" <?= $row['status'] == 'processing' ? 'selected' : '' ?>>Processing</option>
                                <option value="completed" <?= $row['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                <option value="cancelled" <?= $row['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                            <button type="submit" class="btn btn-primary" style="padding: 0.5rem 0.75rem; font-size: 0.8rem;"><i class='bx bx-check'></i></button>
                        </form>
                    </td>
                    <td style="color: var(--text-secondary);"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                    <td>
                        <form action="" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this order permanently?')"><i class='bx bx-trash'></i></button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
