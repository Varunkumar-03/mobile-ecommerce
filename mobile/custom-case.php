<?php 
require_once 'includes/header.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Process "Buy Now / Add to Cart"
    $desc = trim($_POST['description'] ?? '');
    $price = 99.00;
    
    // Ensure uploads dir exists
    $upload_dir = __DIR__ . '/uploads/custom';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    
    $img_path = '';
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('custom_') . '.' . $ext;
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_dir . '/' . $filename)) {
            $img_path = 'uploads/custom/' . $filename;
        }
    }
    
    if (!$img_path) {
        $_SESSION['error'] = "You must upload an image to create a custom cover.";
    } else {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        $custom_id = 'custom_' . uniqid();
        $_SESSION['cart'][$custom_id] = [
            'is_custom' => true,
            'name' => 'Custom Photo Cover',
            'image' => $img_path,
            'desc'  => $desc,
            'price' => $price,
            'qty'   => 1
        ];
        
        $_SESSION['success'] = "Custom Cover added to cart!";
        echo "<script>window.location.href='cart.php';</script>";
        exit;
    }
}
?>

<div class="hero" style="padding: 4rem 5%; text-align: center; background: #f8fafc; border-bottom: 1px solid var(--border);">
    <h1 style="font-size: 2.5rem; color: #0f172a; margin-bottom: 1rem;">Design Your Own Case</h1>
    <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; font-size: 1.1rem;">Upload any memory, pattern, or photo and we'll print it on a premium hard case for just ₹99.</p>
</div>

<div class="container animate-on-scroll" style="max-width: 700px; margin-top: 3rem;">
    <div class="glass-card" style="background: white; border-radius: 1rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); padding: 3rem;">
        
        <div style="text-align: center; margin-bottom: 2.5rem;">
            <div style="font-size: 3rem; font-weight: 800; color: var(--primary);">₹99</div>
            <p style="color: #64748b; font-weight: 500;">Flat rate for any phone model!</p>
        </div>
        
        <form action="" method="POST" enctype="multipart/form-data">
            
            <div class="form-group" style="margin-bottom: 2rem;">
                <label style="font-weight: 700; color: #334155;">1. Upload Your Design/Photo</label>
                <div style="border: 2px dashed #cbd5e1; padding: 2rem; text-align: center; border-radius: 0.5rem; background: #f8fafc; margin-top: 0.5rem;">
                    <i class='bx bx-cloud-upload' style="font-size: 3rem; color: #94a3b8; margin-bottom: 1rem;"></i>
                    <input type="file" name="image_file" id="image_file_input" class="form-control" accept="image/*" required style="max-width: 300px; margin: 0 auto;">
                    <img id="image_preview" src="" alt="Design Preview" style="display: none; max-width: 100%; max-height: 250px; margin: 1.5rem auto 0; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border: 4px solid white;">
                    <small style="display: block; margin-top: 0.5rem; color: #64748b;">High-resolution images work best!</small>
                </div>
            </div>
            
            <div class="form-group" style="margin-bottom: 2.5rem;">
                <label style="font-weight: 700; color: #334155;">2. Instructions & Phone Model (Optional Design Notes)</label>
                <textarea name="description" class="form-control" placeholder="e.g. Please crop the background out, it's for an iPhone 14 Pro..." rows="4" style="margin-top: 0.5rem; background: #f8fafc;"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1.25rem; font-size: 1.2rem; font-weight: 700; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px var(--primary-shadow);">Add to Cart / Buy Now <i class='bx bx-cart-add'></i></button>
        </form>
    </div>
</div>

<script>
document.getElementById('image_file_input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('image_preview');
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
