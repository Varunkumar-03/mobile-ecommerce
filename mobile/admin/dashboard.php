<?php require_once 'includes/header.php'; ?>

<h1 style="margin-bottom: 2rem; font-size: 2.25rem; color: #0f172a; font-weight: 800; letter-spacing: -0.02em;">Overview Dashboard</h1>
<div class="grid grid-4" style="margin-bottom: 3rem;">
    <!-- Revenue Card -->
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 2rem 1.5rem; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); transition: transform 0.2s;">
        <div style="background: #eef2ff; width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
            <i class='bx bx-rupee' style="font-size: 2.2rem; color: #4f46e5;"></i>
        </div>
        <h3 style="color: #64748b; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Total Revenue</h3>
        <div style="font-size: 2rem; font-weight: 800; color: #0f172a;">
            ₹<?= number_format($pdo->query("SELECT SUM(total_price) FROM orders")->fetchColumn() ?: 0, 2) ?>
        </div>
    </div>
    
    <!-- Orders Card -->
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 2rem 1.5rem; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); transition: transform 0.2s;">
        <div style="background: #ecfdf5; width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
            <i class='bx bx-shopping-bag' style="font-size: 2.2rem; color: #10b981;"></i>
        </div>
        <h3 style="color: #64748b; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Total Orders</h3>
        <div style="font-size: 2rem; font-weight: 800; color: #0f172a;">
            <?= $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn() ?>
        </div>
    </div>
    
    <!-- Pending Custom Card -->
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 2rem 1.5rem; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); transition: transform 0.2s;">
        <div style="background: #fef3c7; width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
            <i class='bx bx-paint' style="font-size: 2.2rem; color: #f59e0b;"></i>
        </div>
        <h3 style="color: #64748b; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Pending Custom</h3>
        <div style="font-size: 2rem; font-weight: 800; color: #0f172a;">
            <?= $pdo->query("SELECT COUNT(*) FROM custom_requests WHERE status='pending'")->fetchColumn() ?>
        </div>
    </div>
    
    <!-- Customers Card -->
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 2rem 1.5rem; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); transition: transform 0.2s;">
        <div style="background: #fdf2f8; width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
            <i class='bx bx-user' style="font-size: 2.2rem; color: #ec4899;"></i>
        </div>
        <h3 style="color: #64748b; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Customers</h3>
        <div style="font-size: 2rem; font-weight: 800; color: #0f172a;">
            <?= $pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn() ?>
        </div>
    </div>
</div>

<div style="background: white; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 2rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
    <h2 style="margin-bottom: 1.5rem; font-size: 1.5rem; border-bottom: 1px solid var(--border); padding-bottom: 1rem; color: #0f172a;">Recent Orders</h2>
    <div class="table-responsive">
        <table style="width: 100%; text-align: left; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 1rem 0; color: #64748b; font-weight: 600;">Order ID</th>
                    <th style="padding: 1rem 0; color: #64748b; font-weight: 600;">Customer</th>
                    <th style="padding: 1rem 0; color: #64748b; font-weight: 600;">Amount</th>
                    <th style="padding: 1rem 0; color: #64748b; font-weight: 600;">Status</th>
                    <th style="padding: 1rem 0; color: #64748b; font-weight: 600;">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT o.*, u.name as customer_name FROM orders o JOIN users u ON o.customer_id = u.id ORDER BY o.id DESC LIMIT 5");
                $orders = $stmt->fetchAll();
                if (empty($orders)) echo "<tr><td colspan='5' class='text-center' style='padding: 2rem 0; color: #94a3b8;'>No recent orders</td></tr>";
                foreach ($orders as $row):
                ?>
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 1rem 0; font-weight: 600; color: #475569;">#<?= $row['id'] ?></td>
                    <td style="padding: 1rem 0; font-weight: 500;"><?= htmlspecialchars($row['customer_name']) ?></td>
                    <td style="padding: 1rem 0; font-weight: 800; color: #10b981;">₹<?= number_format($row['total_price'], 2) ?></td>
                    <td style="padding: 1rem 0;"><span class="badge badge-<?= strtolower(htmlspecialchars($row['status'])) ?>"><?= ucfirst(htmlspecialchars($row['status'])) ?></span></td>
                    <td style="padding: 1rem 0; color: #64748b; font-size: 0.9rem;"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
/* Reset specific to this dashboard view so it doesn't leak */
.main-content { background-color: #f8fafc; }
</style>

<?php require_once 'includes/footer.php'; ?>
