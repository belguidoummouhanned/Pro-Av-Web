# Robotech Club Website

A simple PHP-based website for managing a robotics club with member registration and admin panel.

## Requirements

- XAMPP (or similar PHP development environment)
- MySQL database
- PHP 7.4 or higher

## Installation

1. Download and extract this project to your XAMPP `htdocs` folder

2. Start Apache and MySQL from XAMPP Control Panel

3. Create the database:
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `robotech_club`
   - Import the SQL file: `database/setup.sql`
   - OR manually run the SQL commands in that file

4. Update database configuration if needed:
   - Open `config.php`
   - Modify DB_HOST, DB_USER, DB_PASS if your setup is different

5. Access the website:
   - Main site: http://localhost/[your-folder-name]
   - Admin panel: http://localhost/[your-folder-name]/admin/login.php

## Default Admin Login

- Username: `admin`
- Password: `admin123`

## Features

- **Public Pages:**
  - Home page with club introduction
  - About page with mission and values
  - Projects page showcasing robotics projects
  - Join page with registration form

- **Admin Panel:**
  - Secure login with password hashing
  - View all registered members
  - Delete members
  - Session-based authentication

## Technologies Used

- PHP (server-side scripting)
- MySQL (database)
- HTML5 (markup)
- CSS3 (styling)
- Vanilla JavaScript (interactivity)

## Security Features

- Password hashing with bcrypt
- Prepared statements to prevent SQL injection
- Session-based authentication
- Input validation and sanitization

## File Structure

```
/
├── admin/
│   ├── login.php
│   ├── members.php
│   └── logout.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── main.js
├── includes/
│   ├── header.php
│   └── footer.php
├── database/
│   └── setup.sql
├── config.php
├── index.php
├── about.php
├── projects.php
├── join.php
└── README.md
```

## Notes

- Make sure Apache and MySQL are running in XAMPP
- The database connection uses 'root' with no password (default XAMPP setup)
- All passwords are securely hashed using PHP's password_hash()
- The website is responsive and works on mobile devices
