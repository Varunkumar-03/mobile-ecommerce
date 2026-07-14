<?php require_once 'includes/header.php'; ?>

<style>
.zapvi-hero {
    background: #f8fafc;
    padding: 5rem 5%;
    text-align: center;
    border-bottom: 1px solid var(--border);
}
.zapvi-hero h1 { font-size: 2.8rem; font-weight: 800; color: #0f172a; margin-bottom: 1.5rem; line-height: 1.2; letter-spacing: -0.02em;}
.zapvi-hero p { font-size: 1.2rem; color: #475569; max-width: 800px; margin: 0 auto 2.5rem; }
.brand-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 1rem; margin-top: 2rem; }
.brand-card {
    background: white; border: 1px solid var(--border); border-radius: 0.5rem; padding: 1.5rem 1rem;
    text-align: center; font-weight: 700; color: #334155; transition: var(--transition);
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); text-transform: uppercase; letter-spacing: 0.05em; font-size: 0.9rem;
}
.brand-card:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border-color: var(--primary); color: var(--primary); }
.section-title { text-align: center; font-size: 2rem; font-weight: 800; margin-bottom: 2rem; color: #0f172a; text-transform: uppercase; letter-spacing: 0.05em;}
</style>

<section class="zapvi-hero animate-on-scroll">
    <div class="container" style="padding: 0;">
        <h1>Custom Photo Printed Mobile Back Cover And Cases Online @ Rs. 99</h1>
        <p>Design or Customize Your Mobile Back Covers with Your Own Photo. Available for all Phone Models. 100% Easy Returns.</p>
        <a href="custom-case.php" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1.25rem; font-weight: 700; border-radius: 0.5rem;">Start Designing Now</a>
    </div>
</section>

<section class="container animate-on-scroll" style="margin-top: 3rem;">
    <h2 class="section-title">Shop by Phone Brand</h2>
    <div class="brand-grid">
        <a href="shop.php?brand=Apple" class="brand-card">Apple</a>
        <a href="shop.php?brand=Samsung" class="brand-card">Samsung</a>
        <a href="shop.php?brand=OnePlus" class="brand-card">OnePlus</a>
        <a href="shop.php?brand=Vivo" class="brand-card">Vivo</a>
        <a href="shop.php?brand=Oppo" class="brand-card">Oppo</a>
        <a href="shop.php?brand=Xiaomi" class="brand-card">Xiaomi</a>
    </div>
</section>

<section class="container animate-on-scroll" style="margin-top: 2rem;">
    <h2 class="section-title">Trending Cases</h2>
    <div class="grid grid-4">
        <?php
        $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 8");
        while ($p = $stmt->fetch()):
        ?>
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
        <?php endwhile; ?>
    </div>
    
    <div class="text-center" style="margin-top: 3.5rem;">
        <a href="shop.php" class="btn btn-outline" style="padding: 1rem 3rem; font-weight: 700; border-radius: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em;">View All Mobile Covers</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
