# Dashboard Panel (PHP + MySQL)

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=fff&style=flat)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=fff&style=flat)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?logo=tailwind-css&logoColor=fff&style=flat)


A simple authentication system with register/login flow and a basic dashboard built with PHP, MySQL, and sessions.

## Features
- User registration and login with password hashing
- Session management with timeout
- PDO for secure database queries

## Setup
```bash
# 1. Create database
CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

# 2. Add .env file
DB_HOST=127.0.0.1
DB_NAME=dashboard_demo
DB_USER=demo_user
DB_PASS=demo_pass

# 3. Run locally
php -S localhost:8000

## Note
Do not commit real credentials. This project is for demonstration purposes only.


