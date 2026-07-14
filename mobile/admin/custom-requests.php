<?php require_once 'includes/header.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $id = $_POST['id'] ?? 0;
    
    if ($_POST['action'] == 'update_status') {
        $status = $_POST['status'] ?? 'pending';
        $quote = $_POST['price_quote'] ?? null;
        if ($quote === '') $quote = null;
        
        $stmt = $pdo->prepare("UPDATE custom_requests SET status = ?, price_quote = ? WHERE id = ?");
        $stmt->execute([$status, $quote, $id]);
        $_SESSION['success'] = "Request #$id updated.";
    } elseif ($_POST['action'] == 'delete') {
        $stmt = $pdo->prepare("DELETE FROM custom_requests WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success'] = "Request deleted.";
    }
    header("Location: custom-requests.php");
    exit;
}
?>

<div class="d-flex justify-between align-center" style="margin-bottom: 2rem;">
    <h1 style="font-size: 2.25rem;">Custom Case Requests</h1>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table>
            <thead><tr><th>ID</th><th>Customer</th><th>Model</th><th>Details</th><th>Status & Quote</th><th>Actions</th></tr></thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT c.*, u.name as customer_name, u.email FROM custom_requests c JOIN users u ON c.customer_id = u.id ORDER BY c.id DESC");
                while ($row = $stmt->fetch()):
                ?>
                <tr>
                    <td style="font-weight: 600; color: var(--text-secondary);">#<?= $row['id'] ?></td>
                    <td>
                        <div style="font-weight: 600;"><?= htmlspecialchars($row['customer_name']) ?></div>
                        <div style="font-size: 0.85rem; color: var(--text-secondary);"><?= htmlspecialchars($row['email']) ?></div>
                    </td>
                    <td style="font-weight: 500;"><?= htmlspecialchars($row['phone_model']) ?></td>
                    <td style="max-width: 250px;"><p style="font-size: 0.9rem; color: var(--text-secondary);"><?= htmlspecialchars($row['description']) ?></p></td>
                    <td>
                        <form action="" method="POST" style="display:flex; flex-direction: column; gap: 0.5rem; max-width: 150px;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <select name="status" class="form-control" style="padding: 0.5rem; font-size: 0.85rem;">
                                <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="approved" <?= $row['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                                <option value="rejected" <?= $row['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                <option value="completed" <?= $row['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                            </select>
                            <input type="number" step="1" name="price_quote" value="<?= $row['price_quote'] ?>" class="form-control" placeholder="Quote (₹)" style="padding: 0.5rem; font-size: 0.85rem;">
                            <button type="submit" class="btn btn-primary" style="padding: 0.25rem; font-size: 0.8rem;">Update</button>
                        </form>
                    </td>
                    <td style="vertical-align: top;">
                        <form action="" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-danger" style="margin-top: 0.2rem;" onclick="return confirm('Delete this request?')"><i class='bx bx-trash'></i></button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
