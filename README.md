# Vibgyor - PHP Ecommerce Site

Vibgyor is a PHP + MySQL ecommerce web application with a customer storefront and an admin panel.

## Features
- Customer registration, login, logout
- Product listing and product detail pages
- Category, price, and sorting filters on products
- Search suggestions
- Cart management (add, edit, remove)
- Checkout and payment flow (credit/debit/UPI simulation)
- My Orders page with order status tracking
- Admin product management (add product, add variant info)
- Admin order workflow (new, processed, shipped, completed)
- Contact form and admin message view

## Tech Stack
- PHP (mysqli)
- MySQL / MariaDB
- HTML, CSS, JavaScript, jQuery
- Bootstrap

## Project Structure
- `index.php` - storefront home page
- `products.php` - catalog with filters
- `productdetails.php` - product detail and purchase flow
- `viewcart.php`, `checkout.php`, `payment.php`, `myorders.php` - order flow
- `admin/` - admin dashboard and management pages
- `db/vibgyor.sql` - database schema and seed data
- `connection.php` - database connection settings

## Prerequisites
- XAMPP (Apache + MySQL) or equivalent PHP/MySQL environment
- PHP 8.x recommended
- MySQL/MariaDB running locally

## Local Setup (XAMPP)
1. Place this project at `C:\xampp\htdocs\vibgyor`.
2. Start `Apache` and `MySQL` from XAMPP Control Panel.
3. Create a database named `vibgyor` in phpMyAdmin.
4. Import [`db/vibgyor.sql`](db/vibgyor.sql) into the `vibgyor` database.
5. Verify DB settings in [`connection.php`](connection.php):
   - host: `localhost`
   - username: `root`
   - password: ``
   - database: `vibgyor`
6. Open `http://localhost/vibgyor/`.

## Default Seed Credentials
From the included SQL dump:

- Admin
  - URL: `http://localhost/vibgyor/adminlogin.php`
  - Username: `admin@vibgyor.com`
  - Password: `admin123`

- Customer (sample)
  - URL: `http://localhost/vibgyor/login.php`
  - Email: `bibin@gmail.com`
  - Password: `bibin123`

## Key URLs
- Storefront: `http://localhost/vibgyor/`
- Products: `http://localhost/vibgyor/products.php`
- Cart: `http://localhost/vibgyor/viewcart.php`
- Checkout: `http://localhost/vibgyor/checkout.php`
- Admin Login: `http://localhost/vibgyor/adminlogin.php`
- Admin Panel: `http://localhost/vibgyor/admin/`

## Order Status Codes
- `2` - Order placed
- `3` - Order processed
- `4` - Order shipped
- `5` - Order delivered
- `100` - Order cancelled

## Important Notes
- Current authentication stores passwords in plain text.
- SQL queries are written inline and are not parameterized.
- Change all default credentials before any production use.
