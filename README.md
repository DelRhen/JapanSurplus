# 🇯🇵 Japan Surplus — Setup Guide

## Prerequisites
- XAMPP installed (Apache + MySQL + PHP 8.x)

---

## Step 1 — Copy Files
Place the `japan_surplus/` folder inside:
```
C:\xampp\htdocs\japan_surplus\
```

---

## Step 2 — Create the Database
1. Open your browser → go to `http://localhost/phpmyadmin`
2. Click **Import** (top menu)
3. Choose file: `japan_surplus/config/database.sql`
4. Click **Go**

This creates the database, all tables, and a default admin account.

---

## Step 3 — (Optional) Edit DB Credentials
Open `config/db.php` if your MySQL settings differ:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');       // change if you set a MySQL password
define('DB_NAME', 'japan_surplus');
```

---

## Step 4 — Start XAMPP
Start **Apache** and **MySQL** from the XAMPP Control Panel.

---

## Step 5 — Open the Site
| Page             | URL                                          |
|------------------|----------------------------------------------|
| Store (homepage) | http://localhost/japan_surplus/              |
| Admin Login      | http://localhost/japan_surplus/login.php     |
| Admin Dashboard  | http://localhost/japan_surplus/admin/dashboard.php |

---

## Default Admin Credentials
```
Username: admin
Password: admin123
```
> Change these in phpMyAdmin after first login (update the `users` table with a new `password_hash()`).

---

## File Structure
```
japan_surplus/
├── config/
│   ├── db.php              ← DB connection
│   └── database.sql        ← Run this in phpMyAdmin
├── admin/
│   ├── dashboard.php       ← Admin home / stats
│   ├── add_item.php        ← Add new item form
│   ├── edit_item.php       ← Edit item
│   ├── delete_item.php     ← Delete item
│   ├── items.php           ← Manage all items
│   └── orders.php          ← View & update orders
├── user/
│   ├── product.php         ← Product detail page
│   ├── cart.php            ← Shopping cart
│   └── checkout.php        ← Checkout / order form
├── includes/
│   ├── header.php          ← HTML head
│   ├── footer.php          ← Footer + scripts
│   ├── navbar.php          ← Top navigation
│   ├── admin_header.php    ← Admin layout header
│   └── admin_footer.php    ← Admin layout footer
├── assets/
│   ├── css/style.css       ← All styles (palette applied)
│   └── js/app.js           ← Cart helpers, UI JS
├── functions/
│   └── helper.php          ← sanitize, formatPrice, etc.
├── uploads/                ← Item images stored here
├── index.php               ← Main store / product listing
├── login.php               ← Login page
└── logout.php              ← Logout script
```

---

## Color Palette Used
| Name      | Hex       | Usage                    |
|-----------|-----------|--------------------------|
| Cream     | `#f2d1b5` | Backgrounds, highlights  |
| Crimson   | `#9f3434` | Primary buttons, accents |
| Dark Brown| `#331d1d` | Navbar, sidebar, headers |
| Tan       | `#8d7051` | Secondary text, borders  |
| Gold      | `#e1b486` | Accents, brand color     |

---

## Features
- ✅ Mobile-responsive (Bootstrap 5)
- ✅ Product catalog with category filtering + search
- ✅ Shopping cart (session-based)
- ✅ Checkout with order placement
- ✅ Admin dashboard with stats
- ✅ Add / Edit / Delete items with image upload
- ✅ Order management with status updates
- ✅ Low stock alerts on dashboard
- ✅ Condition grading (A/B/C) badges
- ✅ Login/logout system

---

## Next Steps (Suggested)
1. Add **user registration** for customers
2. Add **category management** in admin
3. Add **order export** (PDF/CSV)
4. Add **search suggestions** (AJAX)
5. Add **payment integration** (GCash, PayMaya)
