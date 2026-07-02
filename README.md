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
- MySQL 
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
    phone VARCHAR(15),
    address TEXT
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




## Task 2 - Implementing CRUD Operations
**Timeline:** 6 Days

### Objective
Develop CRUD functionality for managing user data.

### What is CRUD?
| Letter | Meaning | File |
|--------|---------|------|
| C | Create | register.php |
| R | Read | manage_users.php |
| U | Update | edit_user.php |
| D | Delete | delete_user.php |

### Steps Completed
- Extended registration form with phone and address fields
- Built manage_users.php to display all users in table format
- Implemented Edit button with edit_user.php for updating user info
- Implemented Delete button with delete_user.php for removing users

### Updated Project Structure
internship/
├── config.php         # Database connection
├── register.php       # User registration (Create)
├── login.php          # User login
├── dashboard.php      # After login page
├── logout.php         # Logout and destroy session
├── manage_users.php   # Display all users (Read)
├── edit_user.php      # Update user details (Update)
├── delete_user.php    # Delete a user (Delete)
└── README.md          # Project documentation
### Features
- Display all users in a table format
- Edit any user details
- Delete any user with confirmation
- Extended user profile with phone and address
- Protected pages with session authentication