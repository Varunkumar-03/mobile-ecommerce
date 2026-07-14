<?php require_once 'includes/header.php'; 

$brand = $_GET['brand'] ?? '';
$category = $_GET['category'] ?? '';

$query = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($brand) {
    $query .= " AND name LIKE ?";
    $params[] = '%' . $brand . '%';
}
if ($category) {
    if ($category === 'clearprint') {
        $query .= " AND name LIKE '%clear%'"; // Simulate clearprint category finding
    } else {
        $query .= " AND category = ?";
        $params[] = $category;
    }
}
$query .= " ORDER BY id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<div class="container animate-on-scroll">
    <div class="text-center" style="margin-bottom: 3rem;">
        <h1 style="font-size: 2.5rem; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 0.05em; color: #0f172a;">
            <?= $brand ? htmlspecialchars($brand) . ' Cases' : ($category === 'clearprint' ? 'ClearPrint Cases' : 'All Mobile Covers') ?>
        </h1>
        <p style="color: var(--text-secondary);">Browse our collection of expertly crafted, protective mobile cases.</p>
    </div>
    
    <div class="grid grid-4">
        <?php foreach ($products as $p): ?>
        <div class="glass-card product-card">
            <div class="product-img-wrapper" style="height: 250px; background: white; border: 1px solid var(--border);">
                <img src="<?= htmlspecialchars(strpos($p['image_url'], 'http') === 0 ? $p['image_url'] : $p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="product-img" style="height: 100%; object-fit: contain; padding: 1rem;">
            </div>
            <h3 class="product-title" style="font-size: 1.1rem; text-align: center; margin-bottom: 0.25rem;"><?= htmlspecialchars($p['name']) ?></h3>
            <p style="text-align: center; font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 1rem; text-transform: uppercase;"><?= htmlspecialchars($p['category']) ?></p>
            <div style="text-align: center; margin-top: auto; margin-bottom: 1.5rem;">
                <span class="product-price" style="font-size: 1.25rem; color: #ef4444; font-weight: 800;">₹<?= number_format($p['price'], 2) ?></span>
                <span style="text-decoration: line-through; color: #94a3b8; font-size: 0.9rem; margin-left: 0.5rem;">₹<?= number_format($p['price'] * 1.5, 2) ?></span>
            </div>

            <?php if(!empty($p['return_policy']) || !empty($p['replacement_policy']) || !empty($p['warranty_policy'])): ?>
            <div style="margin-bottom: 1.25rem; background: rgba(0,0,0,0.02); border-radius: 0.5rem; padding: 0.75rem; display: flex; flex-direction: column; gap: 0.35rem; border: 1px solid rgba(0,0,0,0.03);">
                <?php if(!empty($p['return_policy'])): ?>
                    <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #4b5563; font-weight: 500;">
                        <i class='bx bx-sync' style="color: #6366f1; font-size: 0.9rem;"></i>
                        <span><?= htmlspecialchars($p['return_policy']) ?></span>
                    </div>
                <?php endif; ?>
                <?php if(!empty($p['replacement_policy'])): ?>
                    <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #4b5563; font-weight: 500;">
                        <i class='bx bx-refresh' style="color: #6366f1; font-size: 0.9rem;"></i>
                        <span><?= htmlspecialchars($p['replacement_policy']) ?></span>
                    </div>
                <?php endif; ?>
                <?php if(!empty($p['warranty_policy'])): ?>
                    <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; color: #4b5563; font-weight: 500;">
                        <i class='bx bx-shield-quarter' style="color: #6366f1; font-size: 0.9rem;"></i>
                        <span><?= htmlspecialchars($p['warranty_policy']) ?></span>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <?php if ($p['category'] == 'custom'): ?>
                <a href="custom-case.php" class="btn btn-outline" style="width: 100%; justify-content: center; font-size: 0.95rem; border-radius: 0.5rem;">Customize</a>
            <?php elseif ($p['stock'] <= 0): ?>
                <button class="btn btn-outline" disabled style="width: 100%; justify-content: center; font-size: 0.95rem; opacity: 0.5; border-radius: 0.5rem;">Out of Stock</button>
            <?php else: ?>
                <a href="add-to-cart.php?id=<?= $p['id'] ?>" class="btn btn-primary" style="width: 100%; justify-content: center; font-size: 0.95rem; border-radius: 0.5rem; background: #1e293b;">Add to Cart</a>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
        
        <?php if(count($products) == 0): ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 0;">
                <i class='bx bx-search' style="font-size: 4rem; color: var(--border); margin-bottom: 1rem;"></i>
                <h3 style="color: #475569; margin-bottom: 1rem;">No cases found for this selection.</h3>
                <a href="shop.php" class="btn btn-primary">View All Cases</a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
