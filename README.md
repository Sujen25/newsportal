# Newsportal

A PHP and MySQL news portal for browsing news articles, managing categories and publications, and reading content in English or Nepali. It includes a public-facing website and a separate admin dashboard.

## Features

- Browse articles with category filtering and pagination
- Read full article details and comments
- Register and log in as a regular user
- Switch between English and Nepali content
- View forex and stock market information
- Manage articles, categories, and site settings from the admin dashboard
- Upload article images and a custom site logo

## Requirements

- XAMPP or another Apache, PHP, and MySQL/MariaDB setup
- PHP 7.4 or newer with MySQLi enabled
- A modern web browser

## Installation

1. Place the project inside the XAMPP web directory, usually:

   ```text
   C:\xampp\htdocs\newsportal
   ```

2. Start **Apache** and **MySQL** from the XAMPP control panel.

3. Open phpMyAdmin:

   ```text
   http://localhost/phpmyadmin
   ```

4. Import `init_db.sql` to create the `newsportal` database, tables, settings, and default admin account.

5. Update `config.php` if your MySQL credentials differ from the defaults:

   ```php
   $DB_HOST = 'localhost';
   $DB_USER = 'root';
   $DB_PASS = '';
   $DB_NAME = 'newsportal';
   ```

6. Open the website:

   ```text
   http://localhost/newsportal/
   ```

## Nepali Language Setup

After importing `init_db.sql`, open:

```text
http://localhost/newsportal/setup_nepali_db.php
```

This adds the optional Nepali title, content, and category fields. The project falls back to English content when Nepali values are missing.

`add_nepali_fields.sql` and `add_default_nepali_categories.php` also provide additional Nepali database setup options.

## Usage

- Public website: `http://localhost/newsportal/index.php`
- Registration: `http://localhost/newsportal/register.php`
- User login: `http://localhost/newsportal/login.php`
- Admin login: `http://localhost/newsportal/admin/login.php`

The base database includes a default admin account:

```text
Username: admin
Password: admin
```

Change this password immediately when deploying the project beyond a local development environment.

## Project Structure

```text
newsportal/
├── index.php                 Public homepage
├── article.php               Individual article and comments
├── category.php              Category article listing
├── login.php                 User login
├── register.php              User registration
├── config.php                Database configuration
├── init_db.sql               Base database schema and seed data
├── setup_nepali_db.php       Nepali database setup
├── admin/                    Admin authentication and management pages
├── includes/                 Shared project components
├── js/                       Browser scripts
├── uploads/images/           Article images
└── uploads/logos/            Site logos
```

## Notes

- Store uploaded files under `uploads/` and ensure the web server has write permission.
- Use `utf8mb4` for MySQL tables to support Nepali and international characters.
- Market and translation features depend on the PHP endpoints and any external services configured in `fetch_fx.php`, `fetch_stock.php`, and `translate.php`.
