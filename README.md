# Bazario — Full-Stack E-commerce Website

A complete e-commerce store built with **HTML, CSS, jQuery, PHP, and MySQL** — no framework needed.

## Features
- Product catalog with categories, search, and product detail pages
- Shopping cart (AJAX add/update/remove, works for guests and logged-in users)
- Checkout with shipping details + Cash on Delivery / Bank Transfer
- Customer accounts: register, login, logout, order history
- Admin panel: dashboard stats, add/edit/delete products, manage order status
- MySQL database with proper foreign keys and sample data (12 products, 5 categories)

## Requirements
- PHP 7.4+ (works with PHP 8.x)
- MySQL / MariaDB
- A local server stack: **XAMPP**, **WAMP**, **MAMP**, or `php -S`

## Setup Instructions (XAMPP / WAMP)

1. **Copy the project folder** into your server's web root:
   - XAMPP (Windows): `C:\xampp\htdocs\bazario`
   - XAMPP (Linux/Mac): `/opt/lampp/htdocs/bazario`
   - WAMP: `C:\wamp64\www\bazario`

2. **Start Apache and MySQL** from your XAMPP/WAMP control panel.

3. **Create the database**:
   - Open `http://localhost/phpmyadmin`
   - Click **Import**, choose the file `database.sql` from this project, and click **Go**.
   - This creates the `bazario` database with all tables and sample data.

4. **Check the DB connection settings** in `config/db.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');       // set your MySQL password here if you have one
   define('DB_NAME', 'bazario');
   ```

5. **Open the site** in your browser:
   ```
   http://localhost/bazario/
   ```

## Login Details

**Admin panel** — `http://localhost/bazario/admin/`
- Email: `admin@bazario.pk`
- Password: `admin123`

**Customer account:** register a new one from the site (`register.php`), or add more via the database.

## Folder Structure
```
bazario/
├── admin/              # Admin panel (dashboard, products, orders)
├── config/             # db.php (connection) + functions.php (helpers)
├── css/style.css        # All site styling
├── js/script.js         # jQuery AJAX (cart actions)
├── includes/            # header.php / footer.php (shared layout)
├── database.sql         # Import this to create the database
├── index.php             # Homepage / product listing
├── product.php           # Product detail page
├── cart.php               # Shopping cart
├── cart_action.php        # AJAX endpoint (add/update/remove)
├── checkout.php           # Shipping + payment form
├── place_order.php        # Order processing
├── order_success.php      # Order confirmation
├── login.php / register.php / logout.php / account.php
```

## Notes
- Product images use placeholder photos (picsum.photos). Replace the `image` URL field for any product (via the admin panel) with your own image links whenever you're ready.
- Prices are shown in PKR (Rs.).
- All database queries use prepared statements to prevent SQL injection, and passwords are hashed with PHP's `password_hash()`.
- Free delivery is applied automatically for orders over Rs. 5,000 (edit this threshold in `checkout.php` and `place_order.php` — search for `5000`).

## Want changes?
Common things you may want to customize:
- **Currency / branding**: `css/style.css` (color variables at the top) and "Bazario" text in `includes/header.php`.
- **Delivery fee & threshold**: `checkout.php` and `place_order.php`.
- **Categories & products**: manage from the Admin Panel, or edit `database.sql` before importing.
