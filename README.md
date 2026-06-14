# Pet Shop Management System v2.0

A professional web-based database management system for pet shop owners to manage pets, products, sales, customers, and inventory.

## Technology Stack

- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP 7.4+ (mysqli)
- **Database:** MySQL / MariaDB
- **Server:** Apache (XAMPP)

## Features

- Modern responsive admin dashboard with charts
- Pet management (Animals & Birds)
- Product & inventory management with low-stock alerts
- Sales management with automatic total calculation
- Customer & phone number management
- Reports with CSV export and print/PDF
- Session-based authentication
- SQL injection protection via prepared statements
- XSS protection via output escaping

## Quick Start (XAMPP)

### 1. Install files

Copy the project to `C:\xampp\htdocs\PetShop\`

### 2. Create database

```sql
CREATE DATABASE petshop_management;
```

Import the schema:

```bash
mysql -u root petshop_management < petshop_management.sql
mysql -u root petshop_management < migrations.sql
```

Or use phpMyAdmin to import both SQL files.

### 3. Configure database

Edit `source code/includes/config.php` if your MySQL credentials differ:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'petshop_management');
```

### 4. Start XAMPP

Start **Apache** and **MySQL** from the XAMPP Control Panel.

### 5. Access the application

Open: **http://localhost/PetShop/source%20code/login.php**

### Login Credentials

| Username | Password  |
|----------|-----------|
| admin    | admin123  |
| abcd     | 123       |
| ishu     | 123       |

## Project Structure

```
PetShop/
├── petshop_management.sql    # Database schema + seed data
├── migrations.sql            # v2.0 upgrades (stock tracking)
├── README.md
└── source code/
    ├── includes/
    │   ├── config.php        # App & DB configuration
    │   ├── db.php            # Database connection
    │   ├── auth.php          # Authentication helpers
    │   ├── header.php        # Shared layout header
    │   └── footer.php        # Shared layout footer
    ├── assets/
    │   ├── css/main.css      # Unified stylesheet
    │   └── js/app.js         # Client-side utilities
    ├── login.php             # Login page
    ├── home.php              # Dashboard
    ├── reports.php           # Reports & export
    ├── inventory.php         # Stock management
    ├── animals.php           # Animal listing
    ├── birds.php             # Bird listing
    ├── petproducts.php       # Product listing
    ├── sales.php             # Sales listing
    ├── customer.php          # Customer listing
    └── ...                   # CRUD add/update/delete pages
```

## Modules

| Module | Pages |
|--------|-------|
| Dashboard | `home.php` |
| Animals | `animals.php`, `animalsadd.php`, `animalsupdate.php` |
| Birds | `birds.php`, `birdsadd.php`, `birdsupdate.php` |
| Products | `petproducts.php`, `productsadd.php`, `productupdate.php` |
| Sales | `sales.php`, `salesadd.php`, `soldpets.php`, `soldproducts.php` |
| Customers | `customer.php`, `customeradd.php`, `phone.php` |
| Inventory | `inventory.php` |
| Reports | `reports.php` |

## v2.0 Improvements

### Bugs Fixed
- Sold products add page was inserting into wrong table
- Wrong navigation links on sold pets page
- Sales insert missing required `total` column
- Deprecated `mysql_error()` replaced with mysqli
- Unprotected delete handlers now require authentication
- Unprotected dashboard converted to session-protected PHP
- Database name case inconsistency handled with fallback
- Missing duplicate entry validation on sales/products

### Security
- Centralized authentication with session checks
- Prepared statements on all updated CRUD operations
- HTML output escaping (`e()` function) prevents XSS
- Input sanitization on all forms

### UI/UX
- Modern dark theme with sidebar navigation
- Responsive mobile-friendly layout
- Unified CSS design system
- Search/filter on all list pages
- Flash notifications for success/error
- Loading indicators on form submit
- Chart.js revenue visualization on dashboard

## Notes

- **Employee Management** and **Purchase Management** are not in the original schema. These would require new database tables and can be added as a future enhancement.
- **Pet image upload** requires a file storage column and upload handler — not included in the original project.
- For PDF export, use the browser Print → Save as PDF on the Reports page.

## License

@tushar_patil
Educational project — free to use and modify.
