# PHP MySQL User Authentication System

## Task 1 - Setup and Basic User Authentication
**Timeline:** 6 Days  
**Company:** ApexPlanet Software Pvt Ltd

---

## Objective
Establish the development environment and implement basic user registration and login system.

---

## Technologies Used
- PHP 8.2
- MySQL (MariaDB)
- MySQLi
- XAMPP (Apache + MySQL)
- HTML
- Git & GitHub

---

## Project Structure
internship/

├── config.php       # Database connection

├── register.php     # User registration page

├── login.php        # User login page

├── dashboard.php    # After login page

├── logout.php       # Logout and destroy session

└── README.md        # Project documentation
---

## Setup Instructions

### 1. Install XAMPP
- Download from https://www.apachefriends.org
- Start Apache and MySQL from XAMPP Control Panel

### 2. Database Setup
- Open phpMyAdmin at `http://localhost/phpmyadmin`
- Create a database called `auth_db`
- Run this SQL:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 3. Run the Project
- Place project folder in `htdocs/internship/`
- Open `http://localhost/internship/register.php`

---

## Features
- User Registration with password hashing
- User Login with session management
- Duplicate email detection
- Secure password storage using PHP `password_hash()`
- Session-based authentication

---

## Deliverables
- Basic PHP-MySQLi connection code
- User registration and login pages with screenshots