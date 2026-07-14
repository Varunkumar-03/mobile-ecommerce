<?php
require_once __DIR__ . '/../config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Mobile Cases | Premium Protection</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Boxicons for icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<nav class="navbar" style="border-bottom: 1px solid #e2e8f0; padding: 1rem 5%; background: white;">
    <a href="index.php" class="brand" style="font-size: 1.8rem; color: #1e293b; letter-spacing: -0.05em;">ZAPVI<span style="color:var(--primary); font-size:1rem; vertical-align:top; font-weight:500;">.in</span></a>
    <ul class="nav-links">
        <li><a href="shop.php" class="<?= basename($_SERVER['PHP_SELF']) == 'shop.php' ? 'active' : '' ?>">Mobile Cover</a></li>
        <li><a href="custom-case.php" class="<?= basename($_SERVER['PHP_SELF']) == 'custom-case.php' ? 'active' : '' ?>">Custom Photo Cover</a></li>
        <li><a href="shop.php?category=clearprint">ClearPrint Case</a></li>
        <li><a href="customer-dashboard.php">Track Order</a></li>
    </ul>
    <div class="nav-actions">
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="admin/dashboard.php" class="btn btn-outline" style="padding: 0.5rem 1rem;"><i class='bx bx-shield'></i> Admin</a>
            <?php else: ?>
                <a href="customer-dashboard.php" class="btn btn-outline" style="padding: 0.5rem 1rem;"><i class='bx bx-user'></i> Account</a>
            <?php endif; ?>
            <a href="logout.php" style="color: #ef4444; font-size: 1.2rem; margin-left: 0.5rem;" title="Logout"><i class='bx bx-log-out'></i></a>
        <?php else: ?>
            <a href="login.php" class="btn btn-outline" style="padding: 0.5rem 1rem;"><i class='bx bx-log-in' ></i> Login</a>
        <?php endif; ?>
        <a href="cart.php" class="btn btn-primary" style="padding: 0.5rem 1rem;"><i class='bx bx-cart-alt' ></i> Cart</a>
    </div>
</nav>

<!-- Alerts display -->
<?php if(isset($_SESSION['success'])): ?>
    <div class="container animate-on-scroll" style="padding-bottom:0; padding-top:1rem;">
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>
<?php if(isset($_SESSION['error'])): ?>
    <div class="container animate-on-scroll" style="padding-bottom:0; padding-top:1rem;">
        <div class="alert alert-error"><?= htmlspecialchars($_SESSION['error']) ?></div>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>
