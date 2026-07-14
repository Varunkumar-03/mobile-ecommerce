<?php
require_once 'includes/header.php';
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
?>
<div class="container animate-on-scroll">
    <h1 style="margin-bottom: 2rem; font-size: 2.5rem;">Welcome, <?= htmlspecialchars($_SESSION['name']) ?>!</h1>
    
    <div class="grid grid-2">
        <div class="glass-card">
            <h2 style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;"><i class='bx bx-shopping-bag'></i> Recent Orders</h2>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Order ID</th><th>Date</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC");
                        $stmt->execute([$user_id]);
                        $orders = $stmt->fetchAll();
                        if (empty($orders)) {
                            echo "<tr><td colspan='4' class='text-center' style='color: var(--text-secondary);'>No orders found.</td></tr>";
                        }
                        foreach ($orders as $order):
                        ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                            <td>₹<?= number_format($order['total_price'], 2) ?></td>
                            <td><span class="badge badge-<?= strtolower(htmlspecialchars($order['status'])) ?>"><?= ucfirst(htmlspecialchars($order['status'])) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        

    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
