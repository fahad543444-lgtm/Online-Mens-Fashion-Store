<?php
/**
 * Admin Add Product Page
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
requireAdmin();

// Get categories
$categories = fetchAll("SELECT * FROM categories ORDER BY name");

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $slug = sanitize($_POST['slug'] ?? '') ?: strtolower(str_replace(' ', '-', preg_replace('/[^a-zA-Z0-9\s-]/', '', $name)));
    $description = sanitize($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $salePrice = !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null;
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $sizes = sanitize($_POST['sizes'] ?? 'S,M,L,XL');
    $colors = sanitize($_POST['colors'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $active = isset($_POST['active']) ? 1 : 0;
    
    // Handle image upload
    $image = 'default.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        
        if (in_array($_FILES['image']['type'], $allowedTypes) && $_FILES['image']['size'] <= $maxSize) {
            $uploadDir = __DIR__ . '/../assets/images/uploads/';
            $fileName = $slug . '_' . time() . '.' . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $image = $fileName;
            } else {
                $error = 'Failed to upload image';
            }
        } else {
            $error = 'Invalid image file. Please use JPG, PNG, or WebP (max 5MB)';
        }
    }
    
    if (empty($error)) {
        // Insert product
        $stmt = $pdo->prepare("
            INSERT INTO products (name, slug, description, price, sale_price, image, category_id, stock, sizes, colors, featured, active)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        try {
            $stmt->execute([$name, $slug, $description, $price, $salePrice, $image, $categoryId, $stock, $sizes, $colors, $featured, $active]);
            $success = 'Product added successfully!';
            
            // Redirect after short delay
            header("Refresh: 1; url=products.php");
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'A product with this slug already exists';
            } else {
                $error = 'Failed to add product: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-logo">
                <a href="<?php echo SITE_URL; ?>/admin/">
                    <span class="logo-text">MF<span class="logo-accent">STORE</span></span>
                    <span class="admin-badge">Admin</span>
                </a>
            </div>
            <nav class="admin-nav">
                <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
                <a href="products.php" class="active"><i class="fas fa-box"></i> Products</a>
                <a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
                <a href="users.php"><i class="fas fa-users"></i> Users</a>
                <div class="nav-divider"></div>
                <a href="<?php echo SITE_URL; ?>/" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a>
                <a href="<?php echo SITE_URL; ?>/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <div>
                    <h1>Add New Product</h1>
                    <p class="text-muted">Fill in the details below</p>
                </div>
                <a href="products.php" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Back to Products
                </a>
            </header>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" class="admin-form">
                <div class="admin-form-grid">
                    <div class="admin-form-main">
                        <div class="admin-card">
                            <h3>Basic Information</h3>
                            
                            <div class="form-group">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="name" class="form-control" required
                                       value="<?php echo $_POST['name'] ?? ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Slug</label>
                                <input type="text" name="slug" class="form-control"
                                       placeholder="auto-generated-from-name"
                                       value="<?php echo $_POST['slug'] ?? ''; ?>">
                                <small class="form-hint">Leave empty to auto-generate from name</small>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="5"><?php echo $_POST['description'] ?? ''; ?></textarea>
                            </div>
                        </div>
                        
                        <div class="admin-card">
                            <h3>Pricing</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Regular Price ($)</label>
                                    <input type="number" name="price" class="form-control" step="0.01" min="0" required
                                           value="<?php echo $_POST['price'] ?? ''; ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Sale Price ($)</label>
                                    <input type="number" name="sale_price" class="form-control" step="0.01" min="0"
                                           placeholder="Leave empty if no sale"
                                           value="<?php echo $_POST['sale_price'] ?? ''; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="admin-card">
                            <h3>Inventory</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Stock Quantity</label>
                                    <input type="number" name="stock" class="form-control" min="0" required
                                           value="<?php echo $_POST['stock'] ?? '0'; ?>">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Category</label>
                                    <select name="category_id" class="form-control" required>
                                        <option value="">Select Category</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                                <?php echo $cat['name']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Available Sizes</label>
                                <input type="text" name="sizes" class="form-control"
                                       placeholder="S, M, L, XL"
                                       value="<?php echo $_POST['sizes'] ?? 'S,M,L,XL'; ?>">
                                <small class="form-hint">Comma-separated list of sizes</small>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Available Colors</label>
                                <input type="text" name="colors" class="form-control"
                                       placeholder="Black, White, Navy"
                                       value="<?php echo $_POST['colors'] ?? ''; ?>">
                                <small class="form-hint">Comma-separated list of colors</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="admin-form-sidebar">
                        <div class="admin-card">
                            <h3>Product Image</h3>
                            
                            <div class="form-group">
                                <label class="form-label">Upload Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <small class="form-hint">JPG, PNG, or WebP (max 5MB)</small>
                            </div>
                            
                            <div class="image-preview" id="imagePreview">
                                <img src="<?php echo SITE_URL; ?>/assets/images/uploads/placeholder.svg" alt="Preview">
                            </div>
                        </div>
                        
                        <div class="admin-card">
                            <h3>Status</h3>
                            
                            <div class="form-group">
                                <label class="form-checkbox">
                                    <input type="checkbox" name="active" checked>
                                    <span>Active (Visible on site)</span>
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-checkbox">
                                    <input type="checkbox" name="featured">
                                    <span>Featured Product</span>
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-save"></i> Save Product
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>
    
    <script>
    // Image preview
    document.querySelector('input[name="image"]').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
    
    // Auto-generate slug from name
    document.querySelector('input[name="name"]').addEventListener('input', function() {
        const slugInput = document.querySelector('input[name="slug"]');
        if (!slugInput.dataset.manual) {
            slugInput.value = this.value.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .substring(0, 50);
        }
    });
    
    document.querySelector('input[name="slug"]').addEventListener('input', function() {
        this.dataset.manual = 'true';
    });
    </script>
</body>
</html>
