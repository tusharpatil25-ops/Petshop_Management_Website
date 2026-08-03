<div align="center">

# 🐾 Pet Shop Management System v2.0

### Modern Web-Based Pet Shop Management System

Manage Pets, Products, Inventory, Customers, Sales, and Reports from a single dashboard.

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)
![License](https://img.shields.io/badge/License-Educational-success?style=for-the-badge)

Developed by **Tushar Patil**

</div>

---

# 📖 Overview

Pet Shop Management System is a professional web-based database management application designed for pet shop owners.

The system helps manage:

- 🐶 Animals
- 🐦 Birds
- 📦 Products
- 📊 Inventory
- 💰 Sales
- 👥 Customers
- 📈 Reports

The application is built using **PHP, MySQL, HTML, CSS and JavaScript** with a modern responsive admin dashboard.

---

# 📸 Application Screenshots

## 🔐 Login Page

![Login](images/Login%20Page%20.png)

---

## 📊 Dashboard

![Dashboard](images/Dashboard(1).png)

---

## 🐶 Animals Module

![Animals](images/Animals.png)

---

## 🐦 Birds Module

![Birds](images/Birds.png)

---

## 🛍️ Products Module

![Products](images/Pet%20Products.png)

---

## 📑 Reports Module

![Reports](images/Reports.png)

---

# ✨ Features

## Dashboard

- Modern Admin Dashboard
- Revenue Analytics
- Monthly Sales Chart
- Recent Transactions
- Total Revenue
- Total Pets
- Total Customers
- Total Products

---

## Pet Management

### Animals

- Add Animal
- Update Animal
- Delete Animal
- Search Animal
- Store Breed, Height, Weight, Fur, Age

### Birds

- Add Bird
- Update Bird
- Delete Bird
- Search Bird
- Manage Bird Categories

---

## Product Management

- Add Products
- Update Products
- Delete Products
- Inventory Tracking
- Product Categories
- Search Products

---

## Sales Management

- Record Sales
- Automatic Total Calculation
- Sold Pets
- Sold Products
- Customer Purchase History

---

## Customer Management

- Customer Records
- Phone Numbers
- Customer Search

---

## Reports

Generate reports for:

- Sales
- Inventory
- Customers
- Pets

Features include:

- Export CSV
- Print Report
- Save as PDF

---

# 🔒 Security Features

- Session Authentication
- Protected Admin Pages
- Prepared Statements
- SQL Injection Protection
- XSS Protection
- Input Validation
- Secure CRUD Operations

---

# 🛠 Technology Stack

| Technology | Description |
|------------|-------------|
| HTML5 | Frontend Structure |
| CSS3 | UI Design |
| JavaScript | Client-side Logic |
| PHP 7.4+ | Backend |
| MySQL | Database |
| Apache | Web Server |
| XAMPP | Development Environment |
| Chart.js | Dashboard Charts |

---

# 📂 Project Structure

```text
PetShop/
│
├── petshop_management.sql
├── migrations.sql
├── README.md
│
└── source code/
    │
    ├── assets/
    │   ├── css/
    │   └── js/
    │
    ├── includes/
    │   ├── auth.php
    │   ├── config.php
    │   ├── db.php
    │   ├── header.php
    │   └── footer.php
    │
    ├── login.php
    ├── home.php
    ├── animals.php
    ├── birds.php
    ├── petproducts.php
    ├── sales.php
    ├── customer.php
    ├── inventory.php
    ├── reports.php
    └── CRUD Pages...
```

---

# 🚀 Installation

## 1 Clone Repository

```bash
git clone https://github.com/yourusername/PetShop.git
```

---

## 2 Move Project

Copy the project into

```
C:\xampp\htdocs\PetShop\
```

---

## 3 Create Database

```sql
CREATE DATABASE petshop_management;
```

---

## 4 Import SQL Files

```bash
petshop_management.sql

migrations.sql
```

using phpMyAdmin or MySQL CLI.

---

## 5 Configure Database

Edit

```
includes/config.php
```

```php
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');
define('DB_NAME','petshop_management');
```

---

## 6 Start XAMPP

Start

- Apache
- MySQL

---

## 7 Open Browser

```
http://localhost/PetShop/source%20code/login.php
```

---

# 🔑 Demo Login

| Username | Password |
|----------|----------|
| admin | admin123 |
| abcd | 123 |
| ishu | 123 |

---

# 📊 Modules

| Module | Description |
|---------|-------------|
| Dashboard | Business Overview |
| Animals | Animal Management |
| Birds | Bird Management |
| Products | Product Management |
| Inventory | Inventory Tracking |
| Sales | Sales Records |
| Customers | Customer Management |
| Reports | CSV / Print Reports |

---

# 🎯 Version 2.0 Improvements

### Fixed

- Incorrect Sales Insert
- Wrong Navigation Links
- Deprecated mysql_error()
- Authentication Issues
- Database Compatibility
- Duplicate Entry Validation

### Added

- Responsive Dashboard
- Modern Dark Theme
- Revenue Charts
- Inventory Alerts
- Search Filters
- CSV Export
- Print Reports
- Flash Notifications

### Security

- Prepared Statements
- Session Authentication
- Input Sanitization
- XSS Protection
- SQL Injection Prevention

---

# 💻 Developer

<div align="center">

## Tushar Patil

**Java Full Stack Developer**

PHP • MySQL • Java • Spring Boot • React • JavaScript

Made with ❤️ for learning and educational purposes.

</div>

---

# 📄 License

This project is developed for educational purposes.

Feel free to learn, modify, and improve it.

---

<div align="center">

⭐ If you like this project, don't forget to star the repository!

</div>
