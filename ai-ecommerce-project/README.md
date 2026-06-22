# MFStore - Men's Fashion E-commerce

A complete, production-ready ecommerce web application for a Men's Fashion Store built with HTML5, CSS3, JavaScript (Vanilla JS), PHP, and MySQL.

## Features

### Customer Features
- Modern responsive homepage with hero section and featured products
- Product listing with filtering (category, price, size) and search
- Product detail pages with image gallery, size/color selection
- Shopping cart with add/remove/update functionality
- Checkout with shipping form and payment method selection
- User registration and login with session management
- Order confirmation and order history

### Admin Panel
- Secure admin login
- Dashboard with statistics (revenue, orders, products, customers)
- Product management (add, edit, delete with image upload)
- Order management with status updates
- User management view

### Design & UX
- Clean, modern men's fashion theme
- Neutral colors (black, white, gray, gold accents)
- Fully responsive (mobile-first)
- Smooth hover effects and transitions
- Sticky navbar with mobile hamburger menu
- Toast notifications
- Loading animations
- Pagination for products

## File Structure

```
/mens-fashion-store
├── /admin
│   ├── index.php         (Dashboard)
│   ├── products.php      (Product list)
│   ├── add_product.php   (Add new product)
│   ├── edit_product.php  (Edit product)
│   ├── orders.php        (Order management)
│   └── users.php         (User list)
├── /assets
│   ├── /css
│   │   ├── styles.css     (Main styles)
│   │   └── admin.css      (Admin panel styles)
│   ├── /js
│   │   └── main.js        (Frontend JavaScript)
│   └── /images
│       └── /uploads       (Product images)
├── /config
│   └── config.php          (Configuration)
├── /includes
│   ├── auth.php            (Authentication functions)
│   ├── db.php              (Database connection)
│   ├── footer.php          (Footer template)
│   └── header.php          (Header template)
├── /api
│   ├── search.php          (Search API)
│   └── product.php         (Product API)
├── index.php               (Homepage)
├── shop.php               (Product listing)
├── product.php            (Product detail)
├── cart.php               (Shopping cart)
├── checkout.php           (Checkout)
├── login.php              (Login)
├── register.php           (Registration)
├── logout.php              (Logout)
├── order-confirmation.php  (Order confirmation)
├── database.sql           (Database schema)
└── README.md              (This file)
```

## Installation Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP, WAMP, MAMP, or Laragon (recommended for local development)

### Step 1: Clone/Download the Project

Download or clone this repository to your web server's document root:

```bash
git clone https://github.com/yourusername/mens-fashion-store.git
```

Or extract the ZIP file to your web root folder (e.g., `htdocs` for XAMPP).

### Step 2: Set Up Database

1. Open phpMyAdmin (usually http://localhost/phpmyadmin)

2. Create a new database:
   - Click "New" in the left sidebar
   - Name it `mens_fashion_store`
   - Select UTF-8 Unicode collation
   - Click "Create"

3. Import the database schema:
   - Select the newly created database
   - Click "Import" tab
   - Choose the `database.sql` file from the project folder
   - Click "Go"

This will create all required tables and insert sample data including:
- Admin user (email: admin@mfstore.com, password: admin123)
- 6 product categories
- 18 sample products
- Sample reviews

### Step 3: Configure Database Connection

Open `config/config.php` and update the database credentials if needed:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mens_fashion_store');
define('DB_USER', 'root');      // Change if using different user
define('DB_PASS', '');          // Set your MySQL password if any
```

### Step 4: Set Up Upload Directory

Create the uploads directory if it doesn't exist:

```bash
mkdir -p assets/images/uploads
```

Make sure the uploads directory is writable:

```bash
# Linux/Mac
chmod 755 assets/images/uploads

# Windows (XAMPP)
# Should be writable by default
```

### Step 5: Access the Application

- **Store Frontend**: http://localhost/ai-ecommerce-project/
- **Admin Panel**: http://localhost/ai-ecommerce-project/admin/
- **Admin Login**: admin@mfstore.com / admin123

## Default Admin Credentials

- **Email**: admin@mfstore.com
- **Password**: admin123

**Important**: Change the admin password after first login!

## Adding Product Images

1. Copy your product images to `assets/images/uploads/`
2. Supported formats: JPG, PNG, WebP
3. Recommended size: 800x1000 pixels (3:4 aspect ratio)
4. Name the files to match the `image` column in the products table, or upload via the admin panel

## Configuration Options

Edit `config/config.php` to customize:

```php
// Site settings
define('SITE_NAME', 'MFStore');
define('SITE_URL', 'http://localhost/ai-ecommerce-project');

// Currency
define('CURRENCY_SYMBOL', '$');

// Shipping
define('FREE_SHIPPING_THRESHOLD', 100.00);  // Free shipping over this amount
define('SHIPPING_COST', 9.99);              // Standard shipping cost

// Tax
define('TAX_RATE', 0.08);  // 8% tax rate

// Pagination
define('PRODUCTS_PER_PAGE', 12);
```

## Security Features

- Prepared statements (PDO) to prevent SQL injection
- Password hashing with bcrypt
- Session-based authentication
- CSRF token protection
- Input validation and sanitization
- Secure file upload handling

## API Endpoints

The application includes several API endpoints for AJAX functionality:

- `GET /api/search.php?q=query` - Product search
- `GET /api/product.php?slug=product-slug` - Get product details
- `POST /cart.php` - Cart operations (add, update, remove)

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome for Android)

## Troubleshooting

### Database Connection Error
- Make sure MySQL is running
- Check database credentials in `config.php`
- Ensure the database exists and has correct permissions

### Images Not Loading
- Check the uploads directory exists and is writable
- Verify file paths in the database match actual file locations
- Clear browser cache

### Session Issues
- Make sure PHP sessions are configured correctly
- Check session save path is writable
- Ensure cookies are enabled in browser

### Admin Panel Not Accessible
- Verify you're logged in as admin
- Check user role in database is set to 'admin'
- Clear browser cookies and try again

## License

This project is for educational and commercial use. Feel free to modify and use it for your own projects.

## Support

For issues or questions, please create an issue on GitHub or contact the developer.

---

Built with care for the men's fashion ecommerce needs.
