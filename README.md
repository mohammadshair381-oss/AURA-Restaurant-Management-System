<div align="center">

# AURA Restaurant Management System

A polished full-stack restaurant management platform built with PHP and MySQL, featuring a responsive customer-facing website, secure authentication, dynamic menu management, reservations, contact handling, and an admin dashboard.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)

![Status](https://img.shields.io/badge/Status-Completed-brightgreen?style=flat-square)
![License](https://img.shields.io/badge/License-Educational-blue?style=flat-square)

Developed as the **Level 3 Project** for the **Codveda Web Development Internship**.

</div>

---

## 📸 Project Preview

![Home Page](docs/images/home.png)

![Admin Dashboard](docs/images/dashboard.png)

---

## 📚 Table of Contents

- [About Project](#-about-project)
- [Key Features](#-key-features)
- [Tech Stack](#-tech-stack)
- [Folder Structure](#-folder-structure)
- [Installation Guide](#-installation-guide)
- [Database Setup](#-database-setup)
- [Login Credentials](#-login-credentials)
- [Screenshots](#-screenshots)
- [Workflow](#-workflow)
- [Security](#-security)
- [Future Scope](#-future-scope)
- [Contributing](#-contributing)
- [License](#-license)
- [Author](#-author)

---

## 🧾 About Project

**AURA Restaurant Management System** is a full-stack web application designed to manage core restaurant operations through a clean PHP and MySQL architecture.

The system provides a responsive public website for visitors and customers, along with an authenticated admin panel for operational control. Admin users can manage menu categories and menu items through complete CRUD workflows, while public users can browse a dynamic menu, register accounts, log in, submit reservations, and send contact messages.

The project focuses on practical full-stack implementation using PHP, PDO, sessions, MySQL, and a structured frontend built with HTML, CSS, and JavaScript.

---

## ✅ Key Features

- [x] Authentication
- [x] Admin Dashboard
- [x] Category CRUD
- [x] Menu CRUD
- [x] Reservation Handling
- [x] Contact Message Handling
- [x] Dynamic Menu Page
- [x] Responsive Design
- [x] Secure Password Hashing
- [x] PDO Database Access
- [x] Session Authentication

---

## 🛠 Tech Stack

| Layer | Technology | Purpose |
|---|---|---|
| Backend | PHP | Server-side application logic |
| Database | MySQL / MariaDB | Persistent data storage |
| Database Access | PDO | Secure database interaction |
| Frontend | HTML5 | Page structure |
| Styling | CSS3 | Responsive UI and visual design |
| Interactivity | JavaScript | Navbar and client-side interactions |
| Local Server | XAMPP | Apache and MySQL development environment |

---

## 📁 Folder Structure

```text
AURA_Restaurant_Management_System/
│
├── actions/
│
├── admin/
│   ├── categories.php
│   ├── dashboard.php
│   └── menu-items.php
│
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── style-old.css
│   │
│   ├── images/
│   │   ├── hero-v2.jpg
│   │   ├── chef-v2.jpg
│   │   ├── starter1.png
│   │   ├── main1.png
│   │   ├── dessert1.png
│   │   └── ...
│   │
│   └── js/
│       └── script.js
│
├── database/
│   └── aura.sql
│
├── includes/
│   ├── auth.php
│   ├── config.php
│   ├── footer.php
│   ├── functions.php
│   ├── header.php
│   └── navbar.php
│
├── uploads/
│
├── about.php
├── contact.php
├── index.php
├── login.php
├── logout.php
├── menu.php
├── register.php
└── README.md
```

---

## ⚙️ Installation Guide

### 1. Clone or download the project

Place the project inside your XAMPP `htdocs` directory.

```text
C:/xampp/htdocs/Codveda-Web-Development-Internship/Level-3/AURA_Restaurant_Management_System/
```

### 2. Start XAMPP services

Open XAMPP Control Panel and start:

```text
Apache
MySQL
```

### 3. Configure database

Import the SQL file from:

```text
database/aura.sql
```

### 4. Open the application

```text
http://localhost/Codveda-Web-Development-Internship/Level-3/AURA_Restaurant_Management_System/
```

---

## 🗄 Database Setup

1. Open phpMyAdmin.
2. Create or select the database:

```sql
aura_restaurant
```

3. Import:

```text
database/aura.sql
```

> The application also includes database bootstrapping logic in `includes/config.php` for local development convenience.

---

## 🔐 Login Credentials

### Admin Account

| Role | Email | Password |
|---|---|---|
| Admin | `admin@aura.com` | `admin123` |

> Change the default admin credentials before using the system outside a local or educational environment.

### User Account

| Role | Access |
|---|---|
| User | Create an account from the Register page |

---

## 🖼 Screenshots

### Home

![Home Page](docs/images/home.png)

### Menu

![Menu Page](docs/images/menu.png)

### Login

![Login Page](docs/images/login.png)

### Dashboard

![Admin Dashboard](docs/images/dashboard.png)

### Categories

![Categories CRUD](docs/images/categories.png)

### Menu CRUD

![Menu CRUD](docs/images/menu-crud.png)

---

## 🔄 Workflow

```mermaid
flowchart TD
    A["Visitor"] --> B["Register"]
    B --> C["Login"]
    C --> D{"Role Check"}
    D -->|"User"| E["Browse Menu"]
    D -->|"Admin"| F["Admin Dashboard"]
    F --> G["Category CRUD"]
    F --> H["Menu Item CRUD"]
    E --> I["Reservation Form"]
    E --> J["Contact Form"]
    G --> K["MySQL Database"]
    H --> K
    I --> K
    J --> K
```

---

## 🛡 Security

| Security Area | Implementation |
|---|---|
| Password Storage | `password_hash()` |
| Password Verification | `password_verify()` |
| Database Access | PDO |
| SQL Protection | Prepared Statements |
| Authentication | PHP Sessions |
| Input Handling | Server-side validation and sanitization |

---

## 🚀 Future Scope

- Online payment gateway integration
- Order management workflow
- Table booking calendar
- Email notifications for reservations
- Image upload for menu items
- Advanced analytics dashboard
- Reservation status management
- Customer order history

---

## 🤝 Contributing

Contributions are welcome for learning and improvement purposes.

To contribute:

```text
1. Fork the project
2. Create a feature branch
3. Commit your changes
4. Open a pull request
```

---

## 📄 License

This project is created for **educational purposes** as part of the Codveda Web Development Internship.

---

## 👤 Author

| Field | Details |
|---|---|
| Name | Mohammad Shair |
| Project | AURA Restaurant Management System |
| Internship | Codveda Web Development Internship |
| Level | Level 3 |

---

<div align="center">

⭐ If you like this project, consider giving it a star.

</div>
