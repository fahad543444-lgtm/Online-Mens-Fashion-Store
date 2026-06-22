<?php
/**
 * Home Page - MFStore Men's Fashion
 */
require_once __DIR__ . '/includes/header.php';

// Get featured products
$featuredProducts = fetchAll("
    SELECT p.*, c.name as category_name, c.slug as category_slug,
           (SELECT AVG(rating) FROM reviews WHERE product_id = p.id AND status = 'approved') as avg_rating,
           (SELECT COUNT(*) FROM reviews WHERE product_id = p.id AND status = 'approved') as reviews_count
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.featured = 1 AND p.active = 1
    ORDER BY p.created_at DESC
    LIMIT 8
");

// Get new arrivals
$newProducts = fetchAll("
    SELECT p.*, c.name as category_name, c.slug as category_slug,
           (SELECT AVG(rating) FROM reviews WHERE product_id = p.id AND status = 'approved') as avg_rating,
           (SELECT COUNT(*) FROM reviews WHERE product_id = p.id AND status = 'approved') as reviews_count
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.active = 1
    ORDER BY p.created_at DESC
    LIMIT 4
");

// Get categories with product counts
$categories = fetchAll("
    SELECT c.*, COUNT(p.id) as product_count
    FROM categories c
    LEFT JOIN products p ON c.id = p.category_id AND p.active = 1
    GROUP BY c.id
    ORDER BY c.name
");

$pageTitle = 'Home';
$pageDescription = 'Discover premium men\'s fashion at MFStore. Shop the latest trends in clothing, shoes, and accessories.';
?>

<!-- Hero Section -->
<style>
.hero {
    position: relative;
    min-height: 100vh;
    width: 100%;
    display: flex;
    align-items: center;
    overflow: hidden;
    background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
}
.hero-bg-img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    z-index: 0;
    opacity: 0.4;
    filter: brightness(0.6) contrast(1.1);
}
.hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0.6) 100%);
    z-index: 1;
}
.hero-content {
    position: relative;
    z-index: 2;
    max-width: 700px;
    padding: 120px 0;
    transform: translateY(20px);
    animation: heroSlideUp 0.8s ease-out forwards;
}
@keyframes heroSlideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.hero-badge {
    display: inline-block;
    padding: 10px 25px;
    background: #0a0a0a;
    border: 1px solid #333;
    border-radius: 50px;
    color: #888;
    font-size: 0.85rem;
    font-weight: 600;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 25px;
}
.hero-title {
    font-size: 5rem;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.1;
    margin-bottom: 25px;
    text-shadow: 4px 4px 30px rgba(0,0,0,1), 0 0 50px rgba(0,0,0,0.8);
}
.hero-title span {
    color: #888;
    font-style: italic;
}
.hero-description {
    font-size: 1.2rem;
    color: rgba(200,200,200,0.9);
    line-height: 1.8;
    margin-bottom: 40px;
    text-shadow: 2px 2px 10px rgba(0,0,0,1);
}
.hero-actions {
    display: flex;
    gap: 20px;
}
.hero-actions .btn-primary {
    background: #0d0d0d;
    border: 2px solid #333;
    color: #fff;
    padding: 18px 40px;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 50px;
}
.hero-actions .btn-primary:hover {
    background: #222;
    border-color: #555;
}
.hero-actions .btn-outline {
    padding: 18px 40px;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 50px;
    color: #fff;
    border: 2px solid rgba(255,255,255,0.2);
    background: rgba(0,0,0,0.3);
}
.hero-actions .btn-outline:hover {
    background: rgba(255,255,255,0.05);
    border-color: rgba(255,255,255,0.4);
}
.hero-scroll {
    position: absolute;
    bottom: 40px;
    left: 50%;
    transform: translateX(-50%);
    color: rgba(255,255,255,0.3);
    text-align: center;
    z-index: 2;
}
.hero-scroll span {
    display: block;
    font-size: 0.75rem;
    letter-spacing: 2px;
    margin-bottom: 10px;
}
@media (max-width: 768px) {
    .hero-title { font-size: 3rem; }
    .hero-actions { flex-direction: column; }
    .hero-content { padding: 80px 0; }
}
</style>

<section class="hero">
    <img src="https://i.pinimg.com/1200x/3e/af/10/3eaf10899ea7b1cc84d9383430bad6aa.jpg" alt="" class="hero-bg-img" style="object-position: center top;">
    <div class="container">
        <div class="hero-content">
            <span class="hero-badge">New Collection 2026</span>
            <h1 class="hero-title">Elevate Your <span>Style</span></h1>
            <p class="hero-description">Discover premium men's fashion that defines modern masculinity. Quality craftsmanship meets timeless design.</p>
            <div class="hero-actions">
                <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag"></i> Shop Now
                </a>
                <a href="<?php echo SITE_URL; ?>/shop.php?featured=1" class="btn btn-outline btn-lg">
                    <i class="fas fa-star"></i> New Arrivals
                </a>
            </div>
        </div>
    </div>
    <div class="hero-scroll">
        <span>SCROLL</span>
        <i class="fas fa-chevron-down"></i>
    </div>
</section>

<!-- Categories Section -->
<style>
.categories-grid {
    transform: translateY(20px);
    animation: sectionSlideUp 0.8s ease-out 0.3s forwards;
    opacity: 0;
}
@keyframes sectionSlideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.category-card {
    transform: translateZ(0);
    transition: transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94), box-shadow 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94), border-color 0.3s ease;
    will-change: transform, box-shadow;
}
.category-card:hover {
    transform: scale(1.06);
    box-shadow: 0 20px 50px rgba(0,0,0,0.35);
    border-color: #666 !important;
}
.category-card:hover .category-icon {
    background: rgba(255,255,255,0.2) !important;
    transform: scale(1.1);
}
.category-icon {
    transform: translateZ(0);
    transition: transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}
</style>
<section class="section" style="background: #0d0d0d; padding: 80px 0;">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title" style="color: #ffffff;">Shop by Category</h2>
            <p class="section-subtitle" style="color: rgba(255,255,255,0.6);">Find exactly what you're looking for</p>
        </div>
        <div class="categories-grid" style="margin-top: 40px;">
            <?php 
            $categoryIcons = [
                'shirts' => 'fa-shirt',
                't-shirts' => 'fa-tshirt',
                'pants' => 'fa-stream',
                'jeans' => 'fa-layer-group',
                'shoes' => 'fa-shoe-prints',
                'accessories' => 'fa-glasses'
            ];
            foreach ($categories as $cat): 
                $icon = $categoryIcons[$cat['slug']] ?? 'fa-shirt';
            ?>
                <div class="category-card" style="background: #1a1a1a; border: 1px solid #333; padding: 40px 30px; border-radius: 16px; text-align: center; position: relative; overflow: hidden;">
                    <div class="category-icon" style="width: 80px; height: 80px; background: rgba(255,255,255,0.08); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas <?php echo $icon; ?>" style="font-size: 2rem; color: #b0b0b0;"></i>
                    </div>
                    <h3 class="category-name" style="color: #ffffff; margin-bottom: 8px;"><?php echo ucfirst($cat['name']); ?></h3>
                    <p class="category-count" style="color: rgba(255,255,255,0.5); font-size: 0.9rem;"><?php echo $cat['product_count']; ?> Products</p>
                    <a href="<?php echo SITE_URL; ?>/shop.php?category=<?php echo $cat['slug']; ?>" class="category-link"></a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Our most popular styles handpicked for you</p>
        </div>
        <div class="products-grid products-grid-4">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $product['image']; ?>" 
                             alt="<?php echo $product['name']; ?>"
                             onerror="this.src='<?php echo SITE_URL; ?>/assets/images/uploads/placeholder.svg'">
                        <?php if ($product['sale_price']): ?>
                            <div class="product-badges">
                                <span class="product-badge product-badge-sale">Sale</span>
                            </div>
                        <?php endif; ?>
                        <div class="product-actions">
                            <button class="product-action-btn wishlist-btn" data-product-id="<?php echo $product['id']; ?>">
                                <i class="far fa-heart"></i>
                            </button>
                            <button class="product-action-btn quick-view-btn" onclick="quickView('<?php echo $product['slug']; ?>')">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        <div class="product-quick-view">
                            <a href="<?php echo SITE_URL; ?>/product.php?slug=<?php echo $product['slug']; ?>">Quick View</a>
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
                            <span class="current"><?php echo formatPrice($product['sale_price'] ?? $product['price']); ?></span>
                            <?php if ($product['sale_price']): ?>
                                <span class="original"><?php echo formatPrice($product['price']); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="product-sizes">
                            <?php 
                            $sizes = explode(',', $product['sizes']);
                            foreach (array_slice($sizes, 0, 4) as $size): 
                            ?>
                                <span class="product-size"><?php echo trim($size); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-primary btn-lg">
                View All Products <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Banner Section -->
<section class="section">
    <div class="container">
        <div class="grid" style="grid-template-columns: repeat(2, 1fr); gap: 30px;">
            <div class="banner" style="background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%); min-height: 350px; border: 1px solid #333;">
                <div class="banner-content">
                    <span style="color: #666; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 2px;">Limited Time</span>
                    <h3 class="banner-title" style="color: #fff; font-size: 2rem; margin: 15px 0;">Up to 40% Off<br>Selected Items</h3>
                    <p style="color: rgba(255,255,255,0.6); margin-bottom: 25px;">Don't miss out on our exclusive sale</p>
                    <a href="<?php echo SITE_URL; ?>/shop.php?on_sale=1" class="btn btn-outline" style="color:#fff;border-color:#444;">Shop Sale</a>
                </div>
            </div>
            <div class="banner" style="background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%); min-height: 350px; border: 1px solid #333;">
                <div class="banner-content">
                    <span style="color: #666; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 2px;">New Season</span>
                    <h3 class="banner-title" style="color: #fff; font-size: 2rem; margin: 15px 0;">Spring Collection<br>Has Arrived</h3>
                    <p style="color: rgba(255,255,255,0.6); margin-bottom: 25px;">Refresh your wardrobe with new styles</p>
                    <a href="<?php echo SITE_URL; ?>/shop.php?featured=1" class="btn btn-outline" style="color:#fff;border-color:#444;">Explore Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- New Arrivals Section -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">New Arrivals</h2>
            <p class="section-subtitle">Fresh styles to start your season right</p>
        </div>
        <div class="products-grid products-grid-4">
            <?php foreach ($newProducts as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $product['image']; ?>" 
                             alt="<?php echo $product['name']; ?>"
                             onerror="this.src='<?php echo SITE_URL; ?>/assets/images/uploads/placeholder.svg'">
                        <div class="product-badges">
                            <span class="product-badge product-badge-new">New</span>
                        </div>
                        <div class="product-actions">
                            <button class="product-action-btn wishlist-btn" data-product-id="<?php echo $product['id']; ?>">
                                <i class="far fa-heart"></i>
                            </button>
                            <button class="product-action-btn quick-view-btn" onclick="quickView('<?php echo $product['slug']; ?>')">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        <div class="product-quick-view">
                            <a href="<?php echo SITE_URL; ?>/product.php?slug=<?php echo $product['slug']; ?>">Quick View</a>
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
                            <span class="current"><?php echo formatPrice($product['sale_price'] ?? $product['price']); ?></span>
                            <?php if ($product['sale_price']): ?>
                                <span class="original"><?php echo formatPrice($product['price']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section">
    <div class="container">
        <div class="grid" style="grid-template-columns: repeat(4, 1fr); gap: 30px;">
            <div class="text-center">
                <div style="width: 80px; height: 80px; margin: 0 auto 20px; background: var(--bg-secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-truck" style="font-size: 1.75rem; color: var(--accent-color);"></i>
                </div>
                <h4 style="margin-bottom: 10px;">Free Shipping</h4>
                <p style="color: var(--text-muted); font-size: 0.875rem;">On orders over $100</p>
            </div>
            <div class="text-center">
                <div style="width: 80px; height: 80px; margin: 0 auto 20px; background: var(--bg-secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-rotate-left" style="font-size: 1.75rem; color: var(--accent-color);"></i>
                </div>
                <h4 style="margin-bottom: 10px;">Easy Returns</h4>
                <p style="color: var(--text-muted); font-size: 0.875rem;">30-day return policy</p>
            </div>
            <div class="text-center">
                <div style="width: 80px; height: 80px; margin: 0 auto 20px; background: var(--bg-secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-shield-halved" style="font-size: 1.75rem; color: var(--accent-color);"></i>
                </div>
                <h4 style="margin-bottom: 10px;">Secure Payment</h4>
                <p style="color: var(--text-muted); font-size: 0.875rem;">100% secure checkout</p>
            </div>
            <div class="text-center">
                <div style="width: 80px; height: 80px; margin: 0 auto 20px; background: var(--bg-secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-headset" style="font-size: 1.75rem; color: var(--accent-color);"></i>
                </div>
                <h4 style="margin-bottom: 10px;">24/7 Support</h4>
                <p style="color: var(--text-muted); font-size: 0.875rem;">Dedicated customer care</p>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="section bg-dark">
    <div class="container">
        <div class="text-center" style="max-width: 600px; margin: 0 auto;">
            <h2 style="color: #fff; margin-bottom: 15px;">Join Our Newsletter</h2>
            <p style="color: rgba(255,255,255,0.7); margin-bottom: 30px;">Subscribe to get special offers, free giveaways, and exclusive deals.</p>
            <form class="newsletter-form" style="max-width: 500px; margin: 0 auto;">
                <input type="email" name="email" placeholder="Enter your email address" required>
                <button type="submit"><i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
