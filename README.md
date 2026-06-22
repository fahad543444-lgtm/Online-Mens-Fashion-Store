# Online Men's Fashion Store 🛒👔

A modern, responsive, and feature-rich E-Commerce web application tailored specifically for men's clothing and lifestyle products. This project is built as a Full-Stack application featuring a dynamic frontend, robust backend management, and relational database handling.

---

## 🚀 Features

### 🛒 Customer-Facing Features
* *Interactive Storefront:* Browse through trending men's apparel, formal wear, and casual outfits.
* *User Authentication:* Secure registration, login, and logout systems for customer accounts.
* *Shopping Cart & Wishlist:* Smooth product addition, quantities management, and a personalized wishlist.
* *Checkout Process:* Structured multi-step checkout with order confirmation and payment verification workflows.
* *Support Hub:* Interactive Contact Us form, Frequently Asked Questions (FAQs), and static informational pages (Privacy Policy, Returns).

### ⚙️ Backend & Architecture
* *Relational Database Design:* Managed tables for user credentials, inventory control, and order tracking.
* *Modular Configuration:* Centralized configuration (config) and modular dynamic component loading (includes).
* *Error Handling:* Custom 404 page redirecting to gracefully handle broken links.

---

## 🛠️ Tech Stack

* *Frontend:* HTML5, CSS3, JavaScript
* *Backend:* PHP (Object-Oriented & Procedural blend)
* *Database:* MySQL
* *Environment:* XAMPP (Apache Control Panel)

---

## 📁 Project Structure

```text
ai-ecommerce-project/
├── assets/                 # Custom CSS stylesheets, JS scripts, and product images
├── config/                 # Database credentials and configuration files
├── includes/               # Reusable partials (Header, Footer, Navbar, Sidebar)
├── database/               # SQL dump file to import into phpMyAdmin
├── index.php               # Homepage / Dynamic storefront routing
├── login.php / logout.php  # Session-based authentication controls
├── product.php            # Detailed single product description view
├── cart.php                # Persistent shopping cart interface
├── checkout.php            # Checkout form processing
└── README.md               # Documentation file
