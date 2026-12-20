# Studio Stitched — Handmade Crochet E-Commerce Store (Group 3)

A full-stack, responsive handmade crochet e-commerce web application built with **HTML5, CSS3, Vanilla JavaScript, PHP 8+, and MySQL (InnoDB)** for local execution on **XAMPP**.

---

## Project Overview

**Studio Stitched** is a boutique online store showcasing handmade crochet bags & pouches, keychains, bookmarks, coasters, amigurumi plushies, and eternal crochet flower bouquets. It includes a customer storefront, PHP session-based shopping cart, authenticated checkout with MySQL transactions and stock deduction, a visual gallery with a JavaScript lightbox, a contact form stored in MySQL, and a role-protected Admin Dashboard.

---

## Group 3 Team Members

| # | Name | Role |
|---|---|---|
| 1 | Mehmoosh | Project Lead and DevOps |
| 2 | Harum | UI/UX Designer |
| 3 | Shaiza | Front-end Developer |
| 4 | Fatima Farhat | JavaScript Developer |
| 5 | Meeram | Back-end Developer (PHP) |
| 6 | Abeera | Database Administrator |
| 7 | Sameer | Content and QA Lead |

---

## Technologies Used

- **Frontend:** HTML5, CSS3 (Grid, Flexbox, custom design tokens from `images/reference/color-scheme.jpeg`), Vanilla JavaScript
- **Backend:** PHP 8.2 (PDO with prepared statements, `password_hash()` / `password_verify()`, CSRF tokens, PHP sessions)
- **Database:** MySQL / MariaDB (`group3_store`, InnoDB engine, 7 tables with foreign keys)
- **Local Server Stack:** XAMPP (Apache + MySQL + phpMyAdmin)

---

## Project Folder Structure

```text
ict-ecommerce-group3/
├── index.php
├── about.php
├── shop.php
├── product.php
├── gallery.php
├── contact.php
├── cart.php
├── checkout.php
├── order-success.php
├── register.php
├── login.php
├── logout.php
├── account.php
├── database.sql
├── ER_Diagram.png
├── ER_Diagram.drawio
├── README.md
├── .htaccess
├── .gitignore
├── includes/
│   ├── db_connect.php
│   ├── header.php
│   ├── footer.php
│   ├── functions.php
│   ├── auth.php
│   ├── admin_auth.php
│   ├── admin_nav.php
│   └── product_card.php
├── admin/
│   ├── index.php
│   ├── products.php
│   ├── add-product.php
│   ├── edit-product.php
│   ├── delete-product.php
│   ├── orders.php
│   ├── order-details.php
│   └── messages.php
├── assets/
│   ├── css/style.css
│   └── js/script.js
├── images/
│   ├── logo/
│   ├── products/
│   ├── gallery/
│   ├── team/
│   └── reference/
└── uploads/
```

---

## XAMPP Installation & Setup Instructions

1. **Install XAMPP** (PHP 8.x + MariaDB/MySQL + Apache).
2. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Copy the `ict-ecommerce-group3` folder into `C:\xampp\htdocs\ict-ecommerce-group3`.
4. Open **phpMyAdmin** at `http://localhost/phpmyadmin`.
5. Click **Import**, choose `database.sql` from the project root, and execute it.
   - This automatically creates the `group3_store` database, all 7 tables, foreign keys, and sample records (12 products, 4 categories, 8 gallery posts, 1 admin, 3 test customers, 2 sample orders, 2 contact messages).
6. Check `includes/db_connect.php` if your MySQL credentials differ from standard XAMPP defaults:
   - Host: `localhost`
   - Username: `root`
   - Password: `""` (empty)
   - Database: `group3_store`
7. Open the storefront in your browser:
   - **Storefront URL:** `http://localhost/ict-ecommerce-group3/`
   - **Admin Dashboard URL:** `http://localhost/ict-ecommerce-group3/admin/index.php`

---

## Test Accounts (Development Credentials)

### Admin Account
- **Email:** `admin@studiostitched.pk`
- **Password:** `Admin@1234`

### Customer Test Accounts
- **Email:** `ayesha@example.com` | **Password:** `Customer@123`
- **Email:** `zainab@example.com` | **Password:** `Customer@123`
- **Email:** `hamza@example.com` | **Password:** `Customer@123`

---

## Customer & Admin Testing Guide

1. **Browse & Filter:** Visit `shop.php`, filter by category pills, or search by keyword (e.g., `tulip`, `keychain`, `pouch`).
2. **Cart & Guest Checkout Guard:** Add products to your bag (`cart.php`), adjust quantities (clamped to live stock), and click **Proceed to Checkout**. As a guest, you are redirected to `login.php` and returned to `checkout.php` after signing in.
3. **Order & Stock Deduction:** Complete checkout (`checkout.php`). A MySQL transaction inserts into `orders` and `order_items`, deducts `products.stock`, clears the bag, and opens `order-success.php`.
4. **Contact Form:** Submit a message on `contact.php` and view it inside `admin/messages.php`.
5. **Admin Management:** Sign in as Admin and test adding, editing, and deleting products (`admin/products.php`), updating order status (`admin/order-details.php`), and reading/deleting messages (`admin/messages.php`).
