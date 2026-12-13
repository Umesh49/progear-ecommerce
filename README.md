# ProGear Sports Store

Full-stack sports equipment e-commerce platform with shopping cart, user accounts, and admin management.

## Tech Stack

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL

## Key Features

- Admin dashboard for product and order management
- Shopping cart workflow
- Checkout and order processing
- User authentication (login & registration)
- Contact and customer inquiry pages

## Local Setup (PHP & MySQL)

1. Clone the repository into your local PHP server root (e.g., `htdocs/` for XAMPP) or run PHP's built-in server.
2. Start Apache/PHP and MySQL.
3. Create `progear_db` and import `schema.sql`.
4. Verify database host, username, password, and database name in `includes/config.php`.
5. Open `index.php` in your browser (or run `php -S localhost:8000`).

## Static HTML Demo

A standalone static frontend version is available in [`demo-html/`](./demo-html/) and can be opened directly in a browser or hosted on GitHub Pages without PHP/MySQL.

## Project Structure

```text
progear-ecommerce/
├── ajax/ (4 files)
├── css/ (1 files)
├── demo-html/ (31 files)
├── includes/ (4 files)
├── js/ (1 files)
├── public/ (19 files)
├── about.php
├── account.php
├── admin.php
├── cart.php
├── checkout.php
├── contact.php
├── faq.php
├── index.php
├── login.php
├── logout.php
├── product-detail.php
├── products.php
├── README.md
└── schema.sql
```
