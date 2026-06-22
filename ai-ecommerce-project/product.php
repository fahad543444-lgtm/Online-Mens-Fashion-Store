<?php
/**
 * Product Detail Page
 */
require_once __DIR__ . '/includes/header.php';

// Get product slug
$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';

// Get product
$product = fetchOne("
    SELECT p.*, c.name as category_name, c.slug as category_slug,
           (SELECT AVG(rating) FROM reviews WHERE product_id = p.id AND status = 'approved') as avg_rating,
           (SELECT COUNT(*) FROM reviews WHERE product_id = p.id AND status = 'approved') as reviews_count
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.slug = ? AND p.active = 1
", [$slug]);

if (!$product) {
    header("HTTP/1.0 404 Not Found");
    include __DIR__ . '/404.php';
    exit();
}

// Get product reviews
$reviews = fetchAll("
    SELECT r.*, u.name as user_name
    FROM reviews r
    LEFT JOIN users u ON r.user_id = u.id
    WHERE r.product_id = ? AND r.status = 'approved'
    ORDER BY r.created_at DESC
    LIMIT 5
", [$product['id']]);

// Get related products
$relatedProducts = fetchAll("
    SELECT p.*, c.name as category_name
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.category_id = ? AND p.id != ? AND p.active = 1
    ORDER BY RAND()
    LIMIT 4
", [$product['category_id'], $product['id']]);

// Parse images
$productImages = [];
if ($product['image']) {
    $productImages[] = $product['image'];
}
if ($product['images']) {
    $additionalImages = json_decode($product['images'], true);
    if (is_array($additionalImages)) {
        $productImages = array_merge($productImages, $additionalImages);
    }
}

$pageTitle = $product['name'];
$pageDescription = substr(strip_tags($product['description']), 0, 160);

// Stock status
$stockStatus = 'in-stock';
$stockText = 'In Stock';
if ($product['stock'] <= 0) {
    $stockStatus = 'out-of-stock';
    $stockText = 'Out of Stock';
} elseif ($product['stock'] <= 5) {
    $stockStatus = 'low-stock';
    $stockText = 'Only ' . $product['stock'] . ' left!';
}

// Parse sizes
$sizes = $product['sizes'] ? explode(',', $product['sizes']) : [];
$colors = $product['colors'] ? explode(',', $product['colors']) : [];
?>

<!-- Breadcrumb -->
<div class="bg-light py-3" style="margin-top: var(--header-height);">
    <div class="container">
        <nav style="font-size: 0.875rem; color: var(--text-muted);">
            <a href="<?php echo SITE_URL; ?>/" style="color: var(--text-muted);">Home</a>
            <span class="mx-2">/</span>
            <a href="<?php echo SITE_URL; ?>/shop.php" style="color: var(--text-muted);">Shop</a>
            <span class="mx-2">/</span>
            <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $product['category_slug']; ?>" style="color: var(--text-muted);">
                <?php echo ucfirst($product['category_name']); ?>
            </a>
            <span class="mx-2">/</span>
            <span style="color: var(--text-color);"><?php echo $product['name']; ?></span>
        </nav>
    </div>
</div>

<!-- Product Detail -->
<section class="product-detail">
    <div class="container">
        <div class="product-detail-grid">
            <!-- Product Gallery -->
            <div class="product-gallery">
                <div class="product-main-image">
                    <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $productImages[0] ?? 'placeholder.svg'; ?>" 
                         alt="<?php echo $product['name']; ?>"
                         id="mainProductImage"
                         onerror="this.src='<?php echo SITE_URL; ?>/assets/images/uploads/placeholder.svg'">
                </div>
                <?php if (count($productImages) > 1): ?>
                    <div class="product-thumbnails">
                        <?php foreach ($productImages as $index => $image): ?>
                            <div class="product-thumbnail <?php echo $index === 0 ? 'active' : ''; ?>">
                                <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $image; ?>" 
                                     alt="<?php echo $product['name']; ?>"
                                     onclick="document.getElementById('mainProductImage').src = this.src; 
                                              document.querySelectorAll('.product-thumbnail').forEach(t => t.classList.remove('active'));
                                              this.parentElement.classList.add('active');">
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Product Info -->
            <div class="product-info">
                <span class="product-category"><?php echo ucfirst($product['category_name']); ?></span>
                <h1 class="product-name"><?php echo $product['name']; ?></h1>
                
                <div class="product-rating">
                    <?php 
                    $rating = round($product['avg_rating'] ?? 0);
                    for ($i = 1; $i <= 5; $i++): 
                    ?>
                        <i class="fas fa-star<?php echo $i > $rating ? '-half-alt' : ''; ?>"></i>
                    <?php endfor; ?>
                    <span>(<?php echo $product['reviews_count']; ?> reviews)</span>
                </div>
                
                <div class="product-price">
                    <span class="current"><?php echo formatPrice($product['sale_price'] ?? $product['price']); ?></span>
                    <?php if ($product['sale_price']): ?>
                        <span class="original"><?php echo formatPrice($product['price']); ?></span>
                        <span class="product-badge product-badge-sale" style="margin-left: 10px;">
                            Save <?php echo round((($product['price'] - $product['sale_price']) / $product['price']) * 100); ?>%
                        </span>
                    <?php endif; ?>
                </div>
                
                <p class="product-description"><?php echo $product['description']; ?></p>
                
                <form class="product-options" id="addToCartForm">
                    <!-- Size Selection -->
                    <?php if (!empty($sizes)): ?>
                        <div class="product-option">
                            <div class="product-option-label">
                                Size
                                <button type="button" class="size-guide-btn" onclick="openModal('sizeGuideModal')">Size Guide</button>
                            </div>
                            <div class="product-sizes-options">
                                <?php foreach ($sizes as $index => $size): ?>
                                    <button type="button" 
                                            class="size-option <?php echo $index === 0 ? 'selected' : ''; ?>"
                                            data-size="<?php echo trim($size); ?>">
                                        <?php echo trim($size); ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Color Selection -->
                    <?php if (!empty($colors)): ?>
                        <div class="product-option">
                            <div class="product-option-label">
                                Color: <span id="selectedColor"><?php echo trim($colors[0]); ?></span>
                            </div>
                            <div class="product-colors-options">
                                <?php foreach ($colors as $index => $color): ?>
                                    <button type="button" 
                                            class="color-option <?php echo $index === 0 ? 'selected' : ''; ?>"
                                            data-color="<?php echo trim($color); ?>"
                                            style="background-color: <?php echo strtolower(trim($color)); ?>;">
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Quantity -->
                    <div class="product-option">
                        <div class="product-option-label">Quantity</div>
                        <div class="flex items-center gap-2">
                            <div class="quantity-wrapper">
                                <button type="button" class="quantity-btn qty-minus">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" id="quantity" name="quantity" class="quantity-input" value="1" min="1" max="<?php echo $product['stock']; ?>">
                                <button type="button" class="quantity-btn qty-plus">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <span class="product-stock <?php echo $stockStatus; ?>"><?php echo $stockText; ?></span>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="product-actions-row">
                        <button type="button" class="btn btn-primary btn-lg add-to-cart-btn" 
                                data-product-id="<?php echo $product['id']; ?>"
                                <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                            <i class="fas fa-shopping-bag"></i>
                            <?php echo $product['stock'] > 0 ? 'Add to Cart' : 'Out of Stock'; ?>
                        </button>
                        <button type="button" class="btn btn-outline btn-lg wishlist-btn" data-product-id="<?php echo $product['id']; ?>">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                </form>
                
                <!-- Product Meta -->
                <div class="product-meta">
                    <div class="product-meta-item">
                        <i class="fas fa-truck"></i>
                        <span>Free shipping on orders over Rs <?php echo FREE_SHIPPING_THRESHOLD; ?></span>
                    </div>
                    <div class="product-meta-item">
                        <i class="fas fa-rotate-left"></i>
                        <span>30-day hassle-free returns</span>
                    </div>
                    <div class="product-meta-item">
                        <i class="fas fa-shield-halved"></i>
                        <span>Secure checkout guaranteed</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Tabs -->
        <div class="product-tabs">
            <div class="product-tabs-nav">
                <button class="product-tab-btn active" data-tab="description">Description</button>
                <button class="product-tab-btn" data-tab="reviews">Reviews (<?php echo $product['reviews_count']; ?>)</button>
                <button class="product-tab-btn" data-tab="shipping">Shipping & Returns</button>
            </div>
            
            <!-- Description Tab -->
            <div class="product-tab-content active" id="description">
                <div style="max-width: 800px;">
                    <h3 style="margin-bottom: 20px;">Product Details</h3>
                    <p style="line-height: 1.8; color: var(--text-light);"><?php echo nl2br($product['description']); ?></p>
                    
                    <h4 style="margin: 30px 0 15px;">Features</h4>
                    <ul style="list-style: disc; padding-left: 20px; color: var(--text-light); line-height: 1.8;">
                        <li>Premium quality materials</li>
                        <li>Modern slim fit design</li>
                        <li>Machine washable</li>
                        <li>Imported</li>
                    </ul>
                </div>
            </div>
            
            <!-- Reviews Tab -->
            <div class="product-tab-content" id="reviews">
                <div class="reviews-summary">
                    <div class="reviews-average">
                        <h2><?php echo number_format($product['avg_rating'] ?? 0, 1); ?></h2>
                        <div class="reviews-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star<?php echo $i > $rating ? '-half-alt' : ''; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <span class="reviews-count"><?php echo $product['reviews_count']; ?> reviews</span>
                    </div>
                    <div class="reviews-list">
                        <?php if (empty($reviews)): ?>
                            <p style="color: var(--text-muted); text-align: center; padding: 40px;">No reviews yet. Be the first to review this product!</p>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                                <div class="review-item">
                                    <div class="review-header">
                                        <div class="review-author">
                                            <div class="review-avatar">
                                                <?php echo strtoupper(substr($review['user_name'] ?? 'G', 0, 1)); ?>
                                            </div>
                                            <div class="review-author-info">
                                                <h4><?php echo $review['user_name'] ?? 'Guest'; ?></h4>
                                                <span class="review-date"><?php echo date('F j, Y', strtotime($review['created_at'])); ?></span>
                                            </div>
                                        </div>
                                        <div class="review-rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star<?php echo $i > $review['rating'] ? '-half-alt' : ''; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <div class="review-body">
                                        <p><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Shipping Tab -->
            <div class="product-tab-content" id="shipping">
                <div style="max-width: 800px;">
                    <h3 style="margin-bottom: 20px;">Shipping Information</h3>
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 15px 0; font-weight: 600;">Standard Shipping</td>
                            <td style="padding: 15px 0; color: var(--text-muted);">5-7 business days</td>
                            <td style="padding: 15px 0; text-align: right; color: var(--accent-color);">
                                Rs <?php echo FREE_SHIPPING_THRESHOLD; ?>+ = FREE | Otherwise Rs <?php echo SHIPPING_COST; ?>
                            </td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 15px 0; font-weight: 600;">Express Shipping</td>
                            <td style="padding: 15px 0; color: var(--text-muted);">2-3 business days</td>
                            <td style="padding: 15px 0; text-align: right;">$19.99</td>
                        </tr>
                        <tr>
                            <td style="padding: 15px 0; font-weight: 600;">Next Day Delivery</td>
                            <td style="padding: 15px 0; color: var(--text-muted);">1 business day</td>
                            <td style="padding: 15px 0; text-align: right;">$29.99</td>
                        </tr>
                    </table>
                    
                    <h3 style="margin-bottom: 20px;">Return Policy</h3>
                    <p style="color: var(--text-light); line-height: 1.8; margin-bottom: 15px;">
                        We want you to be completely satisfied with your purchase. If you're not happy with your order, 
                        you can return unused items within 30 days of delivery for a full refund or exchange.
                    </p>
                    <ul style="list-style: disc; padding-left: 20px; color: var(--text-light); line-height: 1.8;">
                        <li>Items must be unworn, unwashed, and with original tags attached</li>
                        <li>Final sale items cannot be returned</li>
                        <li>Return shipping costs are the responsibility of the customer unless the item is defective</li>
                        <li>Refunds will be processed within 5-7 business days after we receive your return</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Related Products -->
        <?php if (!empty($relatedProducts)): ?>
            <div class="section" style="padding-top: 60px;">
                <div class="section-header">
                    <h2 class="section-title">You May Also Like</h2>
                </div>
                <div class="products-grid products-grid-4">
                    <?php foreach ($relatedProducts as $related): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $related['image']; ?>" 
                                     alt="<?php echo $related['name']; ?>"
                                     onerror="this.src='<?php echo SITE_URL; ?>/assets/images/uploads/placeholder.svg'">
                                <div class="product-actions">
                                    <button class="product-action-btn wishlist-btn" data-product-id="<?php echo $related['id']; ?>">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="product-content">
                                <span class="product-category"><?php echo ucfirst($related['category_name']); ?></span>
                                <h3 class="product-name">
                                    <a href="<?php echo SITE_URL; ?>/product.php?slug=<?php echo $related['slug']; ?>">
                                        <?php echo $related['name']; ?>
                                    </a>
                                </h3>
                                <div class="product-price">
                                    <span class="current"><?php echo formatPrice($related['sale_price'] ?? $related['price']); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
// Size selection handler
document.querySelectorAll('.size-option').forEach(option => {
    option.addEventListener('click', function() {
        document.querySelectorAll('.size-option').forEach(opt => opt.classList.remove('selected'));
        this.classList.add('selected');
    });
});

// Color selection handler
document.querySelectorAll('.color-option').forEach(option => {
    option.addEventListener('click', function() {
        document.querySelectorAll('.color-option').forEach(opt => opt.classList.remove('selected'));
        this.classList.add('selected');
        document.getElementById('selectedColor').textContent = this.dataset.color;
    });
});

// Quantity handlers
document.querySelector('.qty-minus')?.addEventListener('click', function() {
    const input = document.getElementById('quantity');
    const value = parseInt(input.value);
    if (value > 1) input.value = value - 1;
});

document.querySelector('.qty-plus')?.addEventListener('click', function() {
    const input = document.getElementById('quantity');
    const value = parseInt(input.value);
    const max = parseInt(input.max);
    if (value < max) input.value = value + 1;
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
