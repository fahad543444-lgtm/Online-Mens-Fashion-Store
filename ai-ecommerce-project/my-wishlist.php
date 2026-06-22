<?php
/**
 * My Wishlist Page
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/header.php';

$pageTitle = 'My Wishlist';

if (!isLoggedIn()) {
    redirect('/login.php');
}

$wishlistItems = fetchAll("
    SELECT w.id as wishlist_id, p.*, c.name as category_name
    FROM wishlist w
    JOIN products p ON w.product_id = p.id
    JOIN categories c ON p.category_id = c.id
    WHERE w.user_id = ?
    ORDER BY w.created_at DESC
", [$_SESSION['user_id']]);
?>
<section class="wishlist-page">
    <div class="container">
        <h1 class="page-title" style="margin-top: 100px; margin-bottom: 30px;">My Wishlist (<?php echo count($wishlistItems); ?>)</h1>
        
        <?php if (empty($wishlistItems)): ?>
            <div style="text-align: center; padding: 60px 20px;">
                <i class="far fa-heart" style="font-size: 4rem; color: var(--border-color); margin-bottom: 20px;"></i>
                <h2 style="margin-bottom: 10px;">Your wishlist is empty</h2>
                <p style="color: var(--text-muted); margin-bottom: 20px;">Browse our products and add items you love!</p>
                <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-primary">
                    <i class="fas fa-shopping-bag"></i> Browse Products
                </a>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($wishlistItems as $product): 
                    $discount = $product['sale_price'] ? round((($product['price'] - $product['sale_price']) / $product['price']) * 100) : 0;
                ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $product['image']; ?>" 
                                 alt="<?php echo $product['name']; ?>"
                                 onerror="this.src='<?php echo SITE_URL; ?>/assets/images/uploads/placeholder.svg'">
                            <?php if ($product['sale_price']): ?>
                                <div class="product-badges">
                                    <span class="product-badge product-badge-sale">-<?php echo $discount; ?>%</span>
                                </div>
                            <?php endif; ?>
                            <div class="product-actions">
                                <button class="product-action-btn wishlist-btn active" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-heart"></i>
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
                                <span class="current">Rs <?php echo number_format($product['sale_price'] ?? $product['price']); ?></span>
                                <?php if ($product['sale_price']): ?>
                                    <span class="original">Rs <?php echo number_format($product['price']); ?></span>
                                <?php endif; ?>
                            </div>
                            <button class="btn btn-primary btn-block" style="margin-top: 15px;" onclick="addToCart(<?php echo $product['id']; ?>, 1)">
                                <i class="fas fa-shopping-bag"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
    margin-bottom: 60px;
}
.product-card {
    background: var(--bg-secondary);
    border-radius: 12px;
    overflow: hidden;
}
.product-card:hover { box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
.product-image { position: relative; height: 280px; overflow: hidden; }
.product-image img { width: 100%; height: 100%; object-fit: cover; }
.product-badges { position: absolute; top: 15px; left: 15px; }
.product-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
.product-badge-sale { background: #dc3545; color: #fff; }
.product-actions { position: absolute; top: 15px; right: 15px; display: flex; flex-direction: column; gap: 8px; }
.product-action-btn { width: 40px; height: 40px; border-radius: 50%; background: #fff; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; }
.product-action-btn:hover { background: var(--accent-color); color: #fff; }
.product-action-btn.wishlist-btn.active { background: #dc3545; color: #fff; }
.product-content { padding: 20px; }
.product-name { margin: 10px 0; font-size: 1.1rem; }
.product-name a { color: var(--heading-color); text-decoration: none; }
.product-name a:hover { color: var(--accent-color); }
.product-price { display: flex; align-items: center; gap: 10px; margin-top: 10px; }
.product-price .current { font-size: 1.25rem; font-weight: 600; color: var(--accent-color); }
.product-price .original { font-size: 0.9rem; color: var(--text-muted); text-decoration: line-through; }
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
