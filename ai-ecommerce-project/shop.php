<?php
/**
 * Shop Page - Product Listing
 */
require_once __DIR__ . '/includes/header.php';

// Get filter parameters
$categorySlug = isset($_GET['category']) ? sanitize($_GET['category']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$minPrice = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$maxPrice = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 1000;
$sizes = isset($_GET['sizes']) ? explode(',', $_GET['sizes']) : [];
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'latest';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

// Get categories for sidebar
$allCategories = fetchAll("SELECT * FROM categories ORDER BY name");

// Build query
$whereConditions = ['p.active = 1'];
$params = [];

if ($categorySlug) {
    $whereConditions[] = 'c.slug = ?';
    $params[] = $categorySlug;
}

if ($search) {
    $whereConditions[] = '(p.name LIKE ? OR p.description LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($minPrice > 0) {
    $whereConditions[] = '(p.sale_price >= ? OR (p.sale_price IS NULL AND p.price >= ?))';
    $params[] = $minPrice;
    $params[] = $minPrice;
}

if ($maxPrice < 1000) {
    $whereConditions[] = '(p.sale_price <= ? OR (p.sale_price IS NULL AND p.price <= ?))';
    $params[] = $maxPrice;
    $params[] = $maxPrice;
}

// Sort options
$sortOptions = [
    'latest' => 'p.created_at DESC',
    'price_asc' => 'COALESCE(p.sale_price, p.price) ASC',
    'price_desc' => 'COALESCE(p.sale_price, p.price) DESC',
    'name_asc' => 'p.name ASC',
    'name_desc' => 'p.name DESC'
];
$orderBy = $sortOptions[$sort] ?? 'p.created_at DESC';

// Count total products
$countSql = "SELECT COUNT(*) as total FROM products p 
             JOIN categories c ON p.category_id = c.id 
             WHERE " . implode(' AND ', $whereConditions);
$totalProducts = fetchOne($countSql, $params)['total'];

// Pagination
$perPage = PRODUCTS_PER_PAGE;
$totalPages = ceil($totalProducts / $perPage);
$offset = ($page - 1) * $perPage;

// Get products
$sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
        FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE " . implode(' AND ', $whereConditions) . " 
        ORDER BY {$orderBy} 
        LIMIT {$perPage} OFFSET {$offset}";

$products = fetchAll($sql, $params);

// Get current category name
$currentCategory = null;
if ($categorySlug) {
    $currentCategory = fetchOne("SELECT * FROM categories WHERE slug = ?", [$categorySlug]);
}

// Build pagination URL
function buildPaginationUrl($pageNum) {
    $params = $_GET;
    $params['page'] = $pageNum;
    return '?' . http_build_query($params);
}

// Page meta
if ($search) {
    $pageTitle = 'Search: ' . $search;
    $pageDescription = 'Search results for "' . $search . '"';
} elseif ($currentCategory) {
    $pageTitle = ucfirst($currentCategory['name']);
    $pageDescription = 'Shop ' . $currentCategory['name'] . ' for men';
} else {
    $pageTitle = 'Shop All Products';
    $pageDescription = 'Browse our complete collection of men\'s fashion';
}
?>

<!-- Shop Header -->
<div class="shop-header">
    <div class="container">
        <div class="shop-header-content">
            <div>
                <h1 class="shop-title"><?php echo $pageTitle; ?></h1>
                <p class="shop-result-count"><?php echo $totalProducts; ?> products</p>
            </div>
            <div class="shop-toolbar">
                <button class="shop-filter-toggle" id="filterToggle">
                    <i class="fas fa-filter"></i> Filters
                </button>
                <div class="shop-sort">
                    <select id="sortSelect" onchange="window.location.href=this.value">
                        <?php
                        $sortUrls = [
                            'latest' => buildPaginationUrl(1),
                            'price_asc' => '?sort=price_asc',
                            'price_desc' => '?sort=price_desc',
                            'name_asc' => '?sort=name_asc',
                            'name_desc' => '?sort=name_desc'
                        ];
                        foreach ($sortOptions as $key => $value):
                            $url = strtok($_SERVER["REQUEST_URI"], '?') . '?';
                            $params = $_GET;
                            $params['sort'] = $key;
                            $params['page'] = 1;
                        ?>
                            <option value="<?php echo '?' . http_build_query($params); ?>" <?php echo $sort === $key ? 'selected' : ''; ?>>
                                <?php 
                                $labels = [
                                    'latest' => 'Latest',
                                    'price_asc' => 'Price: Low to High',
                                    'price_desc' => 'Price: High to Low',
                                    'name_asc' => 'Name: A-Z',
                                    'name_desc' => 'Name: Z-A'
                                ];
                                echo $labels[$key];
                                ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="shop-view-toggle">
                    <button class="shop-view-btn active"><i class="fas fa-th"></i></button>
                </div>
            </div>
        </div>
        
        <!-- Active Filters -->
        <?php if ($categorySlug || $search || $minPrice > 0 || $maxPrice < 1000): ?>
            <div class="active-filters mt-2">
                <?php if ($categorySlug): ?>
                    <span class="active-filter">
                        <?php echo ucfirst($categorySlug); ?>
                        <a href="?<?php echo http_build_query(array_filter(array_merge($_GET, ['category' => null]))); ?>">
                            <i class="fas fa-times"></i>
                        </a>
                    </span>
                <?php endif; ?>
                <?php if ($search): ?>
                    <span class="active-filter">
                        Search: "<?php echo htmlspecialchars($search); ?>"
                        <a href="?<?php echo http_build_query(array_filter(array_merge($_GET, ['search' => null]))); ?>">
                            <i class="fas fa-times"></i>
                        </a>
                    </span>
                <?php endif; ?>
                <?php if ($minPrice > 0 || $maxPrice < 1000): ?>
                    <span class="active-filter">
                        Price: $<?php echo $minPrice; ?> - $<?php echo $maxPrice; ?>
                        <a href="?<?php echo http_build_query(array_filter(array_merge($_GET, ['min_price' => null, 'max_price' => null]))); ?>">
                            <i class="fas fa-times"></i>
                        </a>
                    </span>
                <?php endif; ?>
                <a href="<?php echo strtok($_SERVER["REQUEST_URI"], '?'); ?>" class="clear-all-filters">Clear All</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Shop Content -->
<div class="container">
    <div class="shop-content">
        <!-- Sidebar Filters -->
        <aside class="shop-sidebar" id="shopSidebar">
            <div class="shop-widget">
                <h3 class="shop-widget-title">Categories</h3>
                <ul>
                    <li>
                        <a href="<?php echo strtok($_SERVER["REQUEST_URI"], '?'); ?>" <?php echo !$categorySlug ? 'class="active"' : ''; ?>>
                            All Products
                            <span>(<?php echo $totalProducts; ?>)</span>
                        </a>
                    </li>
                    <?php foreach ($allCategories as $cat): 
                        $count = fetchOne("SELECT COUNT(*) as cnt FROM products WHERE category_id = ? AND active = 1", [$cat['id']])['cnt'];
                    ?>
                        <li>
                            <a href="?category=<?php echo $cat['slug']; ?>" <?php echo $categorySlug === $cat['slug'] ? 'class="active"' : ''; ?>>
                                <?php echo ucfirst($cat['name']); ?>
                                <span>(<?php echo $count; ?>)</span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div class="shop-widget">
                <h3 class="shop-widget-title">Price Range</h3>
                <form method="GET" action="">
                    <?php if ($categorySlug): ?><input type="hidden" name="category" value="<?php echo $categorySlug; ?>"><?php endif; ?>
                    <?php if ($search): ?><input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>"><?php endif; ?>
                    <div class="price-inputs">
                        <div class="price-input">
                            <span>Min</span>
                            <input type="number" name="min_price" value="<?php echo $minPrice; ?>" min="0" max="1000">
                        </div>
                        <span class="price-separator">-</span>
                        <div class="price-input">
                            <span>Max</span>
                            <input type="number" name="max_price" value="<?php echo $maxPrice; ?>" min="0" max="1000">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block mt-2">Apply</button>
                </form>
            </div>
            
            <div class="shop-widget">
                <h3 class="shop-widget-title">Sizes</h3>
                <div class="size-filter">
                    <?php foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL', '28', '30', '32', '34', '36'] as $size): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['sizes' => $size])); ?>" 
                           class="size-filter-btn <?php echo in_array($size, $sizes) ? 'active' : ''; ?>">
                            <?php echo $size; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>
        
        <!-- Products Grid -->
        <div class="shop-products">
            <?php if (empty($products)): ?>
                <div class="cart-empty">
                    <i class="fas fa-search cart-empty-icon"></i>
                    <h3>No Products Found</h3>
                    <p>Try adjusting your filters or search terms.</p>
                    <a href="<?php echo SITE_URL; ?>/shop.php" class="btn btn-primary">View All Products</a>
                </div>
            <?php else: ?>
                <div class="products-grid products-grid-3">
                    <?php foreach ($products as $product): ?>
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
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="<?php echo buildPaginationUrl($page - 1); ?>" class="pagination-btn">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <a href="<?php echo buildPaginationUrl($i); ?>" 
                               class="pagination-btn <?php echo $i === $page ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <a href="<?php echo buildPaginationUrl($page + 1); ?>" class="pagination-btn">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.getElementById('filterToggle')?.addEventListener('click', function() {
    document.getElementById('shopSidebar').classList.toggle('active');
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
