<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Sale - Special Offers';
$pageDescription = 'Shop our sale collection with up to 40% off on selected items.';

$saleProducts = fetchAll("
    SELECT p.*, c.name as category_name, c.slug as category_slug
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.sale_price IS NOT NULL AND p.active = 1
    ORDER BY ((p.price - p.sale_price) / p.price) DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/styles.css">
    <style>
        .page-header { background: linear-gradient(135deg, #c5a47e 0%, #a88a68 100%); color: #fff; padding: 100px 0 60px; text-align: center; }
        .page-header h1 { font-size: 2.5rem; margin-bottom: 10px; }
        .products-section { padding: 60px 0; }
        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
        .product-card { background: var(--bg-secondary); border-radius: 12px; overflow: hidden; }
        .product-card:hover { box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .product-image { position: relative; height: 300px; overflow: hidden; }
        .product-image img { width: 100%; height: 100%; object-fit: cover; }
        .product-badges { position: absolute; top: 15px; left: 15px; display: flex; gap: 8px; }
        .product-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
        .product-badge-sale { background: #dc3545; color: #fff; }
        .product-badge-new { background: var(--accent-color); color: #fff; }
        .product-actions { position: absolute; top: 15px; right: 15px; display: flex; flex-direction: column; gap: 8px; }
        .product-action-btn { width: 40px; height: 40px; border-radius: 50%; background: #fff; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        .product-action-btn:hover { background: var(--accent-color); color: #fff; }
        .product-content { padding: 20px; }
        .product-category { color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; }
        .product-name { margin: 10px 0; font-size: 1.1rem; }
        .product-name a { color: var(--heading-color); text-decoration: none; }
        .product-name a:hover { color: var(--accent-color); }
        .product-price { display: flex; align-items: center; gap: 10px; margin-top: 10px; }
        .product-price .current { font-size: 1.25rem; font-weight: 600; color: var(--accent-color); }
        .product-price .original { font-size: 1rem; color: var(--text-muted); text-decoration: line-through; }
        .empty-state { text-align: center; padding: 80px 20px; }
        .empty-state i { font-size: 4rem; color: var(--border-color); margin-bottom: 20px; }
        .empty-state h2 { margin-bottom: 10px; }
        .empty-state p { color: var(--text-muted); }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/includes/header.php'; ?>
    
    <section class="page-header">
        <div class="container">
            <h1>Sale</h1>
            <p>Up to 40% off on selected items</p>
        </div>
    </section>
    
    <section class="products-section">
        <div class="container">
            <?php if (!empty($saleProducts)): ?>
                <div class="products-grid">
                    <?php foreach ($saleProducts as $product): 
                        $discount = round((($product['price'] - $product['sale_price']) / $product['price']) * 100);
                    ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $product['image']; ?>" 
                                     alt="<?php echo $product['name']; ?>"
                                     onerror="this.src='<?php echo SITE_URL; ?>/assets/images/uploads/placeholder.svg'">
                                <div class="product-badges">
                                    <span class="product-badge product-badge-sale">-<?php echo $discount; ?>%</span>
                                </div>
                                <div class="product-actions">
                                    <button class="product-action-btn wishlist-btn" data-product-id="<?php echo $product['id']; ?>">
                                        <i class="far fa-heart"></i>
                                    </button>
                                    <button class="product-action-btn quick-view-btn" onclick="quickView('<?php echo $product['slug']; ?>')">
                                        <i class="far fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="product-content">
                                <span class="product-category"><?php echo ucfirst($product['category_name']); ?></span>
                                <h3 class="product-name">
                                    <a href="<?php echo SITE_URL; ?>/product.php?slug=<?php echo $product['slug']; ?>">
                                        <?php echo $product['name']; ?>
                                    </a>
                                </h3>
                                <div class="product-price">
                                    <span class="current">Rs <?php echo number_format($product['sale_price']); ?></span>
                                    <span class="original">Rs <?php echo number_format($product['price']); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-tags"></i>
                    <h2>No Sale Items Right Now</h2>
                    <p>Check back soon for special offers!</p>
                    <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-primary" style="margin-top: 20px;">Browse All Products</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
