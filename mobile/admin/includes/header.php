<?php
session_start();
require_once __DIR__ . '/../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Aura Cases</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .main-content {
            flex: 1;
            padding: 3rem;
            max-width: calc(100vw - 260px);
            overflow-y: auto;
        }
        .sidebar-brand { font-size: 1.75rem; font-weight: 800; color: #0f172a; text-align: center; margin-bottom: 3rem; letter-spacing: -0.05em; }
        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 0.5rem; }
        .sidebar-menu a {
            display: flex; align-items: center; gap: 1rem;
            padding: 0.85rem 1rem;
            border-radius: 0.5rem;
            color: #64748b;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .sidebar-menu a i { font-size: 1.25rem; }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: #f1f5f9;
            color: #0f172a;
        }
    </style>
</head>
<body>

<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-brand">ZAPVI<span style="color:var(--primary); font-size: 0.85rem; vertical-align:top;">.in</span> Admin</div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>"><i class='bx bx-home-alt'></i> Dashboard</a></li>
            <li><a href="products.php" class="<?= basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : '' ?>"><i class='bx bx-box'></i> Products</a></li>

            <li><a href="orders.php" class="<?= basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : '' ?>"><i class='bx bx-shopping-bag'></i> Orders</a></li>
            <li style="margin-top: auto;"><a href="../index.php"><i class='bx bx-world'></i> View Store</a></li>
            <li><a href="../logout.php" style="color: #ef4444;"><i class='bx bx-log-out'></i> Logout</a></li>
        </ul>
    </aside>
    <main class="main-content">
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success animate-fade-in"><?= htmlspecialchars($_SESSION['success']) ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-error animate-fade-in"><?= htmlspecialchars($_SESSION['error']) ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
