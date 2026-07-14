<?php require_once 'includes/header.php'; 

// Ensure uploads dir exists
$upload_dir = __DIR__ . '/../../uploads';
if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

// Handle Product Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    
    // Default image if no upload
    $img = $_POST['image_url'] ?? '';
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $ext;
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_dir . '/' . $filename)) {
            $img = 'uploads/' . $filename;
        }
    }

    if ($_POST['action'] == 'add') {
        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $desc = trim($_POST['description'] ?? '');
        $category = $_POST['category'] ?? 'regular';
        $stock = (int)($_POST['stock'] ?? 0);
        $return_p = trim($_POST['return_policy'] ?? '');
        $replace_p = trim($_POST['replacement_policy'] ?? '');
        $warranty_p = trim($_POST['warranty_policy'] ?? '');
        
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image_url, stock, category, return_policy, replacement_policy, warranty_policy) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $desc, $price, $img, $stock, $category, $return_p, $replace_p, $warranty_p]);
        $_SESSION['success'] = "Product created successfully.";
        
    } elseif ($_POST['action'] == 'edit') {
        $id = $_POST['id'];
        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $desc = trim($_POST['description'] ?? '');
        $category = $_POST['category'] ?? 'regular';
        $stock = (int)($_POST['stock'] ?? 0);
        $return_p = trim($_POST['return_policy'] ?? '');
        $replace_p = trim($_POST['replacement_policy'] ?? '');
        $warranty_p = trim($_POST['warranty_policy'] ?? '');
        
        if ($img !== '') {
            $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, image_url=?, stock=?, category=?, return_policy=?, replacement_policy=?, warranty_policy=? WHERE id=?");
            $stmt->execute([$name, $desc, $price, $img, $stock, $category, $return_p, $replace_p, $warranty_p, $id]);
        } else {
            // Keep old image
            $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, category=?, return_policy=?, replacement_policy=?, warranty_policy=? WHERE id=?");
            $stmt->execute([$name, $desc, $price, $stock, $category, $return_p, $replace_p, $warranty_p, $id]);
        }
        $_SESSION['success'] = "Product updated successfully.";
    } elseif ($_POST['action'] == 'delete' && isset($_POST['id'])) {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        $_SESSION['success'] = "Product deleted successfully.";
    }
    header("Location: products.php");
    exit;
}
?>

<div class="d-flex justify-between align-center" style="margin-bottom: 2rem;">
    <h1 style="font-size: 2.25rem;">Products</h1>
    <button onclick="document.getElementById('addModal').style.display='flex'" class="btn btn-primary"><i class='bx bx-plus'></i> Add New Case</button>
</div>

<style>
.modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(2px);}
.modal-content { width: 100%; max-width: 600px; background: var(--surface); border: 1px solid var(--border); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); border-radius: 1rem;}
.modal-body { max-height: 80vh; overflow-y: auto; padding-right: 1rem; padding-bottom: 1rem; }
.modal-body::-webkit-scrollbar { width: 6px; }
.modal-body::-webkit-scrollbar-track { background: transparent; }
.modal-body::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.2); border-radius: 3px; }
</style>

<!-- ADD MODAL -->
<div id="addModal" class="modal">
    <div class="glass-card modal-content">
        <div class="d-flex justify-between align-center" style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--border); padding-bottom: 1rem;">
            <h2 style="font-size: 1.5rem;">Add New Collection Piece</h2>
            <button type="button" onclick="document.getElementById('addModal').style.display='none'" class="btn btn-outline" style="padding: 0.5rem; border: none;"><i class='bx bx-x' style="font-size: 1.5rem;"></i></button>
        </div>
        <div class="modal-body">
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <div class="form-group"><label>Product Title</label><input type="text" name="name" class="form-control" required></div>
                <div class="d-flex" style="gap:1rem;">
                    <div class="form-group" style="flex:1;"><label>Price (₹)</label><input type="number" step="1" name="price" class="form-control" required></div>
                    <div class="form-group" style="flex:1;"><label>Initial Stock</label><input type="number" name="stock" class="form-control" value="10" required></div>
                </div>
                <div class="d-flex" style="gap:1rem;">
                    <div class="form-group" style="flex:1;"><label>Category</label>
                        <select name="category" class="form-control">
                            <option value="regular">Regular</option>
                            <option value="custom">Custom (Customizable)</option>
                        </select>
                    </div>
                </div>
                <!-- File Upload -->
                <div class="form-group">
                    <label>Upload Image</label>
                    <input type="file" name="image_file" class="form-control" accept="image/*">
                    <small style="color:var(--text-secondary); display:block; margin-top:0.5rem;">Or provide Image URL below:</small>
                </div>
                <div class="form-group"><input type="url" name="image_url" class="form-control" placeholder="https:// images..."></div>
                
                <div class="d-flex" style="gap:1rem;">
                    <div class="form-group" style="flex:1;"><label>Return Policy</label><input type="text" name="return_policy" placeholder="e.g. 7 Days Return" class="form-control"></div>
                    <div class="form-group" style="flex:1;"><label>Replacement</label><input type="text" name="replacement_policy" placeholder="e.g. 7 Days Replacement" class="form-control"></div>
                </div>
                <div class="form-group"><label>Warranty/Guarantee</label><input type="text" name="warranty_policy" placeholder="e.g. 1 Year Warranty" class="form-control"></div>
                
                <div class="form-group"><label>Marketing Description</label><textarea name="description" class="form-control" required></textarea></div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem; margin-top: 1rem;">Publish Product</button>
            </form>
        </div>
    </div>
</div>

<!-- EDIT MODAL (Filled dynamically via JS) -->
<div id="editModal" class="modal">
    <div class="glass-card modal-content">
        <div class="d-flex justify-between align-center" style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--border); padding-bottom: 1rem;">
            <h2 style="font-size: 1.5rem;">Edit Product</h2>
            <button type="button" onclick="document.getElementById('editModal').style.display='none'" class="btn btn-outline" style="padding: 0.5rem; border: none;"><i class='bx bx-x' style="font-size: 1.5rem;"></i></button>
        </div>
        <div class="modal-body">
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group"><label>Product Title</label><input type="text" name="name" id="edit_name" class="form-control" required></div>
                <div class="d-flex" style="gap:1rem;">
                    <div class="form-group" style="flex:1;"><label>Price (₹)</label><input type="number" step="1" name="price" id="edit_price" class="form-control" required></div>
                    <div class="form-group" style="flex:1;"><label>Stock</label><input type="number" name="stock" id="edit_stock" class="form-control" required></div>
                </div>
                <div class="form-group"><label>Category</label>
                    <select name="category" id="edit_category" class="form-control">
                        <option value="regular">Regular</option>
                        <option value="custom">Custom (Customizable)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Update Image Upload</label>
                    <input type="file" name="image_file" class="form-control" accept="image/*">
                    <small style="color:var(--text-secondary); display:block; margin-top:0.5rem;">Or update Image URL below (leave blank to keep current):</small>
                </div>
                <div class="form-group"><input type="url" name="image_url" id="edit_url" class="form-control" placeholder="https:// images..."></div>
                
                <div class="d-flex" style="gap:1rem;">
                    <div class="form-group" style="flex:1;"><label>Return Policy</label><input type="text" name="return_policy" id="edit_return" placeholder="e.g. 7 Days Return" class="form-control"></div>
                    <div class="form-group" style="flex:1;"><label>Replacement</label><input type="text" name="replacement_policy" id="edit_replacement" placeholder="e.g. 7 Days Replacement" class="form-control"></div>
                </div>
                <div class="form-group"><label>Warranty/Guarantee</label><input type="text" name="warranty_policy" id="edit_warranty" placeholder="e.g. 1 Year Warranty" class="form-control"></div>
                
                <div class="form-group"><label>Description</label><textarea name="description" id="edit_desc" class="form-control" required></textarea></div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem; margin-top: 1rem;">Update Product</button>
            </form>
        </div>
    </div>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table>
            <thead><tr><th>Visual</th><th>Title</th><th>Category</th><th>Stock</th><th>Price</th><th>Actions</th></tr></thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
                while ($row = $stmt->fetch()):
                    $imgSrc = strpos($row['image_url'], 'http') === 0 ? $row['image_url'] : '../' . $row['image_url'];
                ?>
                <tr>
                    <td><img src="<?= htmlspecialchars($imgSrc) ?>" style="width:60px; height:60px; object-fit:cover; border-radius:8px; border: 1px solid rgba(0,0,0,0.1);"></td>
                    <td style="font-weight: 500; font-size: 1.1rem;"><?= htmlspecialchars($row['name']) ?></td>
                    <td><span class="badge <?= $row['category'] == 'custom' ? 'badge-custom' : 'badge-approved' ?>"><?= ucfirst($row['category']) ?></span></td>
                    <td><?= $row['stock'] <= 0 ? '<span class="badge badge-danger">Out of Stock</span>' : $row['stock'] ?></td>
                    <td style="font-weight: 600; color: var(--primary);">₹<?= number_format($row['price'], 2) ?></td>
                    <td>
                        <button type="button" onclick='openEdit(<?= json_encode($row) ?>)' class="btn btn-outline" style="padding:0.25rem 0.5rem;"><i class='bx bx-edit'></i></button>
                        <form action="" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Permanently delete this product?')" style="padding:0.25rem 0.5rem;"><i class='bx bx-trash'></i></button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function openEdit(product) {
    document.getElementById('edit_id').value = product.id;
    document.getElementById('edit_name').value = product.name;
    document.getElementById('edit_price').value = product.price;
    document.getElementById('edit_stock').value = product.stock;
    document.getElementById('edit_category').value = product.category;
    document.getElementById('edit_desc').value = product.description;
    
    if (product.image_url && product.image_url.startsWith('http')) {
        document.getElementById('edit_url').value = product.image_url;
    } else {
        document.getElementById('edit_url').value = '';
    }
    
    document.getElementById('edit_return').value = product.return_policy || '';
    document.getElementById('edit_replacement').value = product.replacement_policy || '';
    document.getElementById('edit_warranty').value = product.warranty_policy || '';
    
    document.getElementById('editModal').style.display='flex';
}
</script>

<?php require_once 'includes/footer.php'; ?>
