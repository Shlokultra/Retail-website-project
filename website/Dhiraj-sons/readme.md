# FreshMart – Grocery Shop Website

A modern, production-ready grocery shop website built with HTML, CSS, JavaScript, and PHP.

## 📁 File Structure

```
grocery/
├── index.html     → Main website (all pages in one)
├── style.css      → Stylesheet (Organic Luxury aesthetic)
├── script.js      → Frontend interactivity & cart logic
├── api.php        → PHP backend API
└── README.md      → This file
```

## 🚀 Features

### Frontend (HTML + CSS + JS)
- ✅ Beautiful hero section with animated produce ring
- ✅ Product catalog with category filtering (6 categories, 24 products)
- ✅ Live search with instant results
- ✅ Shopping cart (sidebar) with qty controls + localStorage persistence
- ✅ Newsletter signup with toast notifications
- ✅ Contact form
- ✅ Fully responsive (mobile-first)
- ✅ Custom cursor with hover effects
- ✅ Scroll animations (IntersectionObserver)
- ✅ Marquee ticker banner

### Backend (PHP)
- ✅ Contact form → saves to MySQL + sends email
- ✅ Newsletter → generates unique 20% coupon + sends welcome email
- ✅ Checkout → saves order to DB + sends confirmation email
- ✅ Products API endpoint
- ✅ One-click DB setup endpoint

## ⚙️ Setup (PHP Backend)

### 1. Requirements
- PHP 7.4+ with PDO extension
- MySQL 5.7+ or MariaDB 10.3+
- A mail server (or SMTP via PHPMailer)

### 2. Configure Database
Edit `api.php` lines 12-15:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'freshmart_db');
```

### 3. Create Database
```sql
CREATE DATABASE freshmart_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Create Tables
Visit in browser:
```
https://yoursite.com/api.php?action=setup
```
This creates all required tables automatically.

### 5. Connect Frontend to Backend
In `script.js`, update the `submitContact` and `subscribeNewsletter` functions to POST to `api.php`:
```js
// Contact form
const response = await fetch('api.php?action=contact', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify(data)
});

// Newsletter
const response = await fetch('api.php?action=subscribe', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ email })
});
```

## 🎨 Design System

| Token | Value |
|-------|-------|
| Primary green | `#2d6a4f` |
| Light green | `#52b788` |
| Pale green | `#d8f3dc` |
| Cream | `#fefae0` |
| Brown accent | `#c4956a` |
| Display font | Playfair Display |
| Body font | DM Sans |

## 📡 API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `api.php?action=contact` | POST | Submit contact form |
| `api.php?action=subscribe` | POST | Newsletter signup |
| `api.php?action=checkout` | POST | Place an order |
| `api.php?action=products` | GET | Get product list |
| `api.php?action=setup` | GET | Create DB tables |

## 🔒 Security Features
- Input sanitization (`htmlspecialchars`, `strip_tags`)
- Prepared statements (PDO) to prevent SQL injection
- Email validation
- Max length validation on all fields
- XSS prevention

## 🌐 Deployment
Upload all files to your web server's public directory and configure the database credentials in `api.php`.

---
Built with 💚 | © 2025 FreshMart