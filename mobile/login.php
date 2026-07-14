<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['success'] = "Welcome back, " . $user['name'] . "!";
        
        if ($user['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<?php require_once 'includes/header.php'; ?>
<div class="container animate-on-scroll">
    <div class="glass-card auth-container">
        <div class="text-center" style="margin-bottom: 2rem;">
            <h1 style="font-size: 2rem;">Welcome Back</h1>
            <p style="color: var(--text-secondary);">Login to your account</p>
        </div>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form action="" method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>
        <p class="text-center" style="margin-top: 1.5rem;">Don't have an account? <a href="register.php" style="color: var(--secondary);">Register here</a></p>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
