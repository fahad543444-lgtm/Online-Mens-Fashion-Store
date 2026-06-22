/**
 * MFStore - Main JavaScript File
 * Handles all frontend interactions
 */

// SITE_URL is now defined in header.php

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initPreloader();
    initHeader();
    initMobileMenu();
    initSearch();
    initModals();
    initCart();
    initProductActions();
    initForms();
    initAnimations();
    initSmoothScroll();
});

/**
 * Smooth Scrolling with RequestAnimationFrame
 */
function initSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - 80;
                
                // Smooth scroll using requestAnimationFrame
                const startPosition = window.pageYOffset;
                const distance = targetPosition - startPosition;
                let startTime = null;
                
                function smoothScroll(currentTime) {
                    if (startTime === null) startTime = currentTime;
                    const timeElapsed = currentTime - startTime;
                    const run = timeElapsed / 800; // 800ms duration
                    
                    if (run < 1) {
                        const easeInOutQuad = run < 0.5 ? 2 * run * run : -1 + (4 - 2 * run) * run;
                        window.scrollTo(0, startPosition + distance * easeInOutQuad);
                        requestAnimationFrame(smoothScroll);
                    } else {
                        window.scrollTo(0, targetPosition);
                    }
                }
                
                requestAnimationFrame(smoothScroll);
            }
        });
    });
}

/**
 * Preloader
 */
function initPreloader() {
    const preloader = document.getElementById('preloader');
    if (preloader) {
        window.addEventListener('load', function() {
            setTimeout(function() {
                preloader.classList.add('loaded');
            }, 500);
        });
    }
}

/**
 * Header Scroll Effect
 */
function initHeader() {
    const header = document.getElementById('header');
    let lastScroll = 0;
    
    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        
        lastScroll = currentScroll;
    });
}

/**
 * Mobile Menu
 */
function initMobileMenu() {
    const menuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const menuOverlay = document.getElementById('mobileMenuOverlay');
    const menuClose = document.getElementById('mobileMenuClose');
    
    if (!menuBtn || !mobileMenu) return;
    
    function openMenu() {
        menuBtn.classList.add('active');
        mobileMenu.classList.add('active');
        menuOverlay.classList.add('active');
        document.body.classList.add('no-scroll');
    }
    
    function closeMenu() {
        menuBtn.classList.remove('active');
        mobileMenu.classList.remove('active');
        menuOverlay.classList.remove('active');
        document.body.classList.remove('no-scroll');
    }
    
    menuBtn.addEventListener('click', openMenu);
    menuClose?.addEventListener('click', closeMenu);
    menuOverlay?.addEventListener('click', closeMenu);
    
    // Close menu on link click
    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeMenu);
    });
}

/**
 * Search Functionality
 */
function initSearch() {
    const searchBtn = document.getElementById('searchBtn');
    const searchWrapper = document.getElementById('searchWrapper');
    const searchDropdown = document.getElementById('searchDropdown');
    const searchInput = document.getElementById('searchInput');
    const suggestions = document.getElementById('searchSuggestions');
    
    if (!searchBtn || !searchWrapper || !searchDropdown) return;
    
    // Toggle search dropdown
    searchBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const isActive = searchWrapper.classList.toggle('active');
        searchDropdown.style.opacity = isActive ? '1' : '0';
        searchDropdown.style.visibility = isActive ? 'visible' : 'hidden';
        searchDropdown.style.transform = isActive ? 'translateY(5px)' : 'translateY(10px)';
        if (isActive) {
            searchInput?.focus();
        }
    });
    
    // Close search on outside click
    document.addEventListener('click', function(e) {
        if (!searchWrapper.contains(e.target)) {
            searchWrapper.classList.remove('active');
            searchDropdown.style.opacity = '0';
            searchDropdown.style.visibility = 'hidden';
        }
    });
    
    // Search suggestions
    let searchTimeout;
    searchInput?.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        if (query.length < 2) {
            if (suggestions) suggestions.innerHTML = '';
            return;
        }
        
        searchTimeout = setTimeout(function() {
            fetchSearchSuggestions(query);
        }, 300);
    });
    
    function fetchSearchSuggestions(query) {
        fetch(`${SITE_URL}/api/search.php?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                if (!data || data.error) {
                    if (suggestions) suggestions.innerHTML = '';
                    return;
                }
                if (suggestions && data.length > 0) {
                    suggestions.innerHTML = data.map(item => {
                        const displayPrice = item.sale_price && item.sale_price < item.price ? item.sale_price : item.price;
                        return `
                            <a href="${SITE_URL}/product.php?slug=${item.slug}" class="search-suggestion-item">
                                <img src="${SITE_URL}/assets/images/uploads/${item.image || 'default.jpg'}" alt="${item.name}">
                                <div class="search-suggestion-info">
                                    <h5>${item.name}</h5>
                                    <span>${formatPrice(displayPrice)}</span>
                                </div>
                            </a>
                        `;
                    }).join('');
                } else if (suggestions) {
                    suggestions.innerHTML = '<p style="padding: 15px; text-align: center; color: var(--text-muted);">No products found</p>';
                }
            })
            .catch(() => {
                if (suggestions) suggestions.innerHTML = '';
            });
    }
}

/**
 * Modal Functions
 */
function initModals() {
    // Close modals on overlay click or close button
    document.querySelectorAll('.modal').forEach(modal => {
        const overlay = modal.querySelector('.modal-overlay');
        const closeBtn = modal.querySelector('.modal-close');
        
        overlay?.addEventListener('click', () => closeModal(modal));
        closeBtn?.addEventListener('click', () => closeModal(modal));
        
        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                closeModal(modal);
            }
        });
    });
}

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.classList.add('no-scroll');
    }
}

function closeModal(modal) {
    if (typeof modal === 'string') {
        modal = document.getElementById(modal);
    }
    if (modal) {
        modal.classList.remove('active');
        document.body.classList.remove('no-scroll');
    }
}

/**
 * Toast Notifications
 */
function showToast(type, title, message, duration = 4000) {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    
    const icons = {
        success: 'fa-check',
        error: 'fa-times',
        warning: 'fa-exclamation',
        info: 'fa-info'
    };
    
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <div class="toast-icon">
            <i class="fas ${icons[type]}"></i>
        </div>
        <div class="toast-content">
            <div class="toast-title">${title}</div>
            <div class="toast-message">${message}</div>
        </div>
        <button class="toast-close">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    container.appendChild(toast);
    
    // Close button
    toast.querySelector('.toast-close').addEventListener('click', () => removeToast(toast));
    
    // Auto remove
    setTimeout(() => removeToast(toast), duration);
}

function removeToast(toast) {
    toast.classList.add('removing');
    setTimeout(() => toast.remove(), 300);
}

/**
 * Cart Functions
 */
function initCart() {
    // Add to cart
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const quantity = document.getElementById('quantity')?.value || 1;
            const size = document.querySelector('.size-option.selected')?.dataset.size;
            const color = document.querySelector('.color-option.selected')?.dataset.color;
            
            addToCart(productId, quantity, size, color);
        });
    });
    
    // Update quantity
    document.querySelectorAll('.quantity-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.quantity-input');
            const cartId = this.dataset.cartId;
            let value = parseInt(input.value);
            const max = parseInt(input.max) || 99;
            
            if (this.classList.contains('qty-plus')) {
                value = Math.min(value + 1, max);
            } else {
                value = Math.max(value - 1, 1);
            }
            
            input.value = value;
            if (cartId) {
                updateCartItem(cartId, value);
            }
        });
    });
    
    // Remove from cart
    document.querySelectorAll('.cart-item-remove').forEach(btn => {
        btn.addEventListener('click', function() {
            const cartId = this.dataset.cartId;
            removeFromCart(cartId);
        });
    });
    
    // Wishlist toggle
    document.querySelectorAll('.wishlist-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.productId;
            toggleWishlist(productId, this);
        });
    });
}

function addToCart(productId, quantity = 1, size = null, color = null) {
    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    if (size) formData.append('size', size);
    if (color) formData.append('color', color);
    
    fetch(`${SITE_URL}/cart.php`, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);
            showToast('success', 'Added to Cart', data.message);
        } else {
            showToast('error', 'Error', data.message);
        }
    })
    .catch(() => {
        showToast('error', 'Error', 'Something went wrong. Please try again.');
    });
}

function updateCartItem(cartId, quantity) {
    const formData = new FormData();
    formData.append('action', 'update');
    formData.append('cart_id', cartId);
    formData.append('quantity', quantity);
    
    fetch(`${SITE_URL}/cart.php`, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartTotals();
        }
    });
}

function removeFromCart(cartId) {
    const formData = new FormData();
    formData.append('action', 'remove');
    formData.append('cart_id', cartId);
    
    fetch(`${SITE_URL}/cart.php`, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const cartItem = document.querySelector(`[data-cart-item="${cartId}"]`);
            if (cartItem) {
                cartItem.style.animation = 'slideOut 0.3s ease forwards';
                setTimeout(() => cartItem.remove(), 300);
            }
            updateCartTotals();
            updateCartBadge(data.cart_count);
            showToast('success', 'Removed', data.message);
            
            // Check if cart is empty
            const remainingItems = document.querySelectorAll('.cart-item');
            if (remainingItems.length === 0) {
                location.reload();
            }
        }
    });
}

function updateCartBadge(count) {
    const badges = document.querySelectorAll('#cartBadge');
    badges.forEach(badge => {
        badge.textContent = count;
        badge.style.transform = 'scale(1.3)';
        setTimeout(() => badge.style.transform = 'scale(1)', 200);
    });
}

function updateCartTotals() {
    fetch(`${SITE_URL}/cart.php?ajax=1`)
        .then(response => response.json())
        .then(data => {
            // Update subtotal
            const subtotalEl = document.querySelector('.cart-subtotal');
            if (subtotalEl) subtotalEl.textContent = formatPrice(data.subtotal);
            
            // Update total
            const totalEl = document.querySelector('.cart-total');
            if (totalEl) totalEl.textContent = formatPrice(data.total);
            
            // Update item totals
            data.items.forEach(item => {
                const itemTotal = document.querySelector(`[data-item-total="${item.cart_id}"]`);
                if (itemTotal) itemTotal.textContent = formatPrice(item.total);
            });
        });
}

function toggleWishlist(productId, btn) {
    const formData = new FormData();
    formData.append('product_id', productId);
    
    fetch(`${SITE_URL}/wishlist.php`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.removed) {
                btn.classList.remove('active');
                btn.querySelector('i').classList.replace('fas', 'far');
            } else {
                btn.classList.add('active');
                btn.querySelector('i').classList.replace('far', 'fas');
            }
            // Update wishlist badge count
            if (data.count !== undefined) {
                updateWishlistBadge(data.count);
            }
            showToast('success', 'Wishlist', data.message);
        } else {
            showToast('error', 'Error', data.message);
        }
    });
}

// Update wishlist badge
function updateWishlistBadge(count) {
    const badge = document.getElementById('wishlistBadge');
    if (badge) badge.textContent = count || 0;
}

/**
 * Product Actions
 */
function initProductActions() {
    // Size selection
    document.querySelectorAll('.size-option').forEach(option => {
        option.addEventListener('click', function() {
            if (this.classList.contains('disabled')) return;
            
            const parent = this.closest('.product-sizes-options');
            parent.querySelectorAll('.size-option').forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
        });
    });
    
    // Color selection
    document.querySelectorAll('.color-option').forEach(option => {
        option.addEventListener('click', function() {
            const parent = this.closest('.product-colors-options');
            parent.querySelectorAll('.color-option').forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
        });
    });
    
    // Product gallery
    const thumbnails = document.querySelectorAll('.product-thumbnail');
    const mainImage = document.querySelector('.product-main-image img');
    
    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', function() {
            thumbnails.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            if (mainImage) {
                mainImage.src = this.querySelector('img').src;
            }
        });
    });
    
    // Product tabs
    const tabBtns = document.querySelectorAll('.product-tab-btn');
    const tabContents = document.querySelectorAll('.product-tab-content');
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const target = this.dataset.tab;
            
            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            
            this.classList.add('active');
            document.getElementById(target)?.classList.add('active');
        });
    });
}

/**
 * Form Handling
 */
function initForms() {
    // Newsletter form
    const newsletterForm = document.getElementById('newsletterForm');
    newsletterForm?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const email = this.querySelector('input[name="email"]').value;
        const successMsg = document.getElementById('newsletterSuccess');
        
        // Simulate subscription
        setTimeout(() => {
            this.style.display = 'none';
            if (successMsg) successMsg.style.display = 'block';
        }, 500);
    });
    
    // Payment method selection
    document.querySelectorAll('.payment-method').forEach(method => {
        method.addEventListener('click', function() {
            document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
            this.classList.add('selected');
            this.querySelector('input[type="radio"]').checked = true;
        });
    });
    
    // Input validation styling
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('blur', function() {
            if (this.checkValidity()) {
                this.classList.remove('error');
                this.classList.add('success');
            } else if (this.value) {
                this.classList.add('error');
                this.classList.remove('success');
            }
        });
        
        input.addEventListener('input', function() {
            this.classList.remove('error');
        });
    });
}

/**
 * Simple Animations
 */
function initAnimations() {
    // No JavaScript animations needed - CSS handles hover zoom
}

function animateCounter(element) {
    const target = parseInt(element.dataset.count);
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;
    
    const updateCounter = () => {
        current += step;
        if (current < target) {
            element.textContent = Math.floor(current);
            requestAnimationFrame(updateCounter);
        } else {
            element.textContent = target;
        }
    };
    
    updateCounter();
}

/**
 * Quick View Product
 */
function quickView(productSlug) {
    fetch(`${SITE_URL}/api/product.php?slug=${productSlug}`)
        .then(response => response.json())
        .then(data => {
            const content = document.getElementById('quickViewContent');
            if (content) {
                content.innerHTML = `
                    <div class="quick-view-image">
                        <img src="${SITE_URL}/assets/images/uploads/${data.image}" alt="${data.name}">
                    </div>
                    <div class="product-info">
                        <span class="product-category">${data.category}</span>
                        <h2 class="product-name">${data.name}</h2>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span>(${data.reviews_count} reviews)</span>
                        </div>
                        <div class="product-price">
                            <span class="current">${formatPrice(data.sale_price || data.price)}</span>
                            ${data.sale_price ? `<span class="original">${formatPrice(data.price)}</span>` : ''}
                        </div>
                        <p class="product-description">${data.description}</p>
                        <div class="product-actions-row">
                            <button class="btn btn-primary add-to-cart-btn" data-product-id="${data.id}">
                                <i class="fas fa-shopping-bag"></i> Add to Cart
                            </button>
                        </div>
                        <a href="${SITE_URL}/product.php?slug=${data.slug}" class="btn btn-outline">
                            View Full Details
                        </a>
                    </div>
                `;
                
                // Re-init cart functionality
                initCart();
                openModal('quickViewModal');
            }
        });
}

// Close quick view
document.getElementById('quickViewClose')?.addEventListener('click', () => {
    closeModal('quickViewModal');
});

document.getElementById('quickViewOverlay')?.addEventListener('click', () => {
    closeModal('quickViewModal');
});

/**
 * Shop Filters
 */
function applyFilters() {
    const urlParams = new URLSearchParams(window.location.search);
    const filters = {};
    
    // Get all filter values
    document.querySelectorAll('.filter-option').forEach(filter => {
        const name = filter.name || filter.dataset.filter;
        const value = filter.value || filter.dataset.value;
        if (value) {
            filters[name] = value;
        }
    });
    
    // Add to URL
    Object.keys(filters).forEach(key => {
        urlParams.set(key, filters[key]);
    });
    
    window.location.search = urlParams.toString();
}

function clearFilters() {
    window.location.search = '';
}

/**
 * Price Format Helper
 */
function formatPrice(price) {
    return 'Rs ' + Math.round(parseFloat(price)).toLocaleString();
}

/**
 * Back to Top Button
 */
const backToTopBtn = document.getElementById('backToTop');
if (backToTopBtn) {
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 500) {
            backToTopBtn.classList.add('visible');
        } else {
            backToTopBtn.classList.remove('visible');
        }
    });
    
    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

/**
 * Image Lazy Loading
 */
document.querySelectorAll('img[data-src]').forEach(img => {
    img.src = img.dataset.src;
    img.removeAttribute('data-src');
});

/**
 * AJAX Helper
 */
async function fetchJSON(url, options = {}) {
    try {
        const response = await fetch(url, options);
        return await response.json();
    } catch (error) {
        console.error('Fetch error:', error);
        return { success: false, message: 'Network error' };
    }
}

/**
 * Toggle Payment Details
 */
function togglePaymentDetails() {
    const selected = document.querySelector('input[name="payment_method"]:checked').value;
    const detailsDiv = document.getElementById('paymentDetails');
    const mobileInput = document.querySelector('input[name="payment_mobile"]');
    const transactionInput = document.querySelector('input[name="transaction_id"]');
    
    if (selected === 'jazzcash' || selected === 'easypaisa') {
        detailsDiv.style.display = 'block';
        mobileInput.required = true;
        transactionInput.required = true;
    } else {
        detailsDiv.style.display = 'none';
        mobileInput.required = false;
        transactionInput.required = false;
    }
}

// Run on page load to set initial state
document.addEventListener('DOMContentLoaded', function() {
    togglePaymentDetails();
});

// Payment method selection handler
function selectPayment(method) {
    document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
    document.querySelector(`input[value="${method}"]`).closest('.payment-method').classList.add('selected');
    document.querySelector(`input[value="${method}"]`).checked = true;
    
    const panel = document.getElementById('mobilePaymentPanel');
    const brand = document.getElementById('paymentBrand');
    const mobileInput = document.getElementById('paymentMobile');
    const transInput = document.getElementById('transactionId');
    
    if (method === 'jazzcash' || method === 'easypaisa') {
        panel.style.display = 'block';
        brand.textContent = method === 'jazzcash' ? 'JazzCash' : 'EasyPaisa';
        mobileInput.required = true;
        transInput.required = true;
    } else {
        panel.style.display = 'none';
        mobileInput.required = false;
        transInput.required = false;
    }
}
