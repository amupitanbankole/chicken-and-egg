# Chicken & Egg — Poultry Store

A PHP 8.2+, MySQL and Bootstrap 5 starter storefront for selling eggs, live chicken and dressed chicken in Nigeria.

## Features
- Responsive storefront and product categories
- Session shopping cart and checkout
- WhatsApp order handoff
- Paystack-ready payment integration point (credentials are configured only through environment variables)
- Customer registration/login and order history
- Wholesale enquiry registration
- Admin dashboard for products, orders, customers and delivery updates

## Setup
1. Create a MySQL database and import `database/schema.sql`.
2. Copy `config/config.example.php` to `config/config.php` and set database details, WhatsApp number and Paystack secret key.
3. Configure your web server document root to this project directory (or point it to `public` if you later move the public entry point).
4. Ensure PHP 8.2+ with PDO MySQL is enabled.
5. Create an admin user manually after registering a normal account, then set that user's role to `admin` in MySQL.

## Payment safety
Never commit live API keys. Paystack checkout is intentionally disabled until a valid secret key is configured. Verify payment status server-side before marking an order as paid.

## Initial admin promotion
```sql
UPDATE users SET role = 'admin' WHERE email = 'your-admin-email@example.com';
```

This is an initial application foundation. Before production launch, configure HTTPS, email delivery, CSRF/session hardening, payment webhook signature verification, backups, and food-safety/delivery policies.
