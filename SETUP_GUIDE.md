# Online Birth and Death Certificate System - Setup Guide

## Project Overview
This is an automated system to register births and deaths online, built with HTML, CSS, JavaScript, PHP, Apache, and MySQL.

## Prerequisites
1. **XAMPP** - Download and install from [https://www.apachefriends.org/download.html](https://www.apachefriends.org/download.html)
2. **Web Browser** - Chrome, Firefox, Safari, etc.

## Quick Setup (Automated)

### Option 1: Run Setup Script
```bash
# Navigate to project directory
cd "/Applications/XAMPP/xamppfiles/htdocs/Online-Birth-and-Death-Certificate-System 2"

# Make script executable
chmod +x setup.sh

# Run setup script
./setup.sh
```

## Manual Setup

### Step 1: Start XAMPP Services
1. Open XAMPP Control Panel or use terminal:
```bash
# Start Apache
sudo /Applications/XAMPP/xamppfiles/bin/httpd -k start

# Start MySQL
sudo /Applications/XAMPP/xamppfiles/bin/mysqld_safe --datadir=/Applications/XAMPP/xamppfiles/var/mysql &
```

### Step 2: Setup Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create database named `obcms_db`
3. Import the SQL file: `database/obcms_db.sql`

Or use command line:
```bash
# Create database
mysql -u root -p -e "CREATE DATABASE obcms_db;"

# Import data
mysql -u root -p obcms_db < database/obcms_db.sql
```

### Step 3: Configure Database Connection
Update database credentials in:
- `admin/includes/dbconnection.php`
- `user/includes/dbconnection.php`

Default configuration:
```php
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');  // Empty for default XAMPP
define('DB_NAME','obcms_db');
```

### Step 4: Set Permissions
```bash
chmod -R 755 "/Applications/XAMPP/xamppfiles/htdocs/Online-Birth-and-Death-Certificate-System 2"
```

## Access URLs

### Main Application
- **Homepage**: `http://localhost/Online-Birth-and-Death-Certificate-System%202/`
- **User Panel**: `http://localhost/Online-Birth-and-Death-Certificate-System%202/user/login.php`
- **Admin Panel**: `http://localhost/Online-Birth-and-Death-Certificate-System%202/admin/login.php`

### Database Management
- **phpMyAdmin**: `http://localhost/phpmyadmin`

## Default Login Credentials

### Admin Login
- **Username**: `admin`
- **Password**: `Test@123`

### Sample User Login
- **Mobile Number**: `8151044847`
- **Password**: `Test@123`

## Project Structure

```
Online-Birth-and-Death-Certificate-System 2/
├── admin/                 # Admin panel
│   ├── includes/         # Database connection & common files
│   ├── css/             # Admin stylesheets
│   ├── js/              # Admin JavaScript files
│   └── *.php            # Admin PHP pages
├── user/                 # User panel
│   ├── includes/        # Database connection & common files
│   ├── css/             # User stylesheets
│   ├── js/              # User JavaScript files
│   └── *.php            # User PHP pages
├── database/            # Database SQL file
├── css/                 # Frontend stylesheets
├── js/                  # Frontend JavaScript
├── img/                 # Images and assets
├── index.php            # Main homepage
└── style.css            # Main stylesheet
```

## Features

### User Features
- User registration and login
- Apply for birth certificate
- Apply for death certificate
- View application status
- Download certificates
- Update profile

### Admin Features
- Admin login
- View all applications
- Approve/reject applications
- Generate certificates
- View reports
- Manage users

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check if MySQL is running
   - Verify database credentials in `dbconnection.php`
   - Ensure database `obcms_db` exists

2. **Apache Not Starting**
   - Check if port 80 is available
   - Stop any other web servers
   - Check XAMPP logs

3. **Permission Denied**
   - Set proper file permissions: `chmod -R 755`
   - Ensure XAMPP has read/write access

4. **Page Not Found**
   - Verify project is in correct XAMPP htdocs directory
   - Check URL encoding for spaces in folder name

### Logs Location
- Apache Error Log: `/Applications/XAMPP/xamppfiles/logs/error_log`
- MySQL Error Log: `/Applications/XAMPP/xamppfiles/var/mysql/[hostname].err`

## Development Notes

### Database Tables
- `tbladmin` - Admin users
- `tbluser` - Regular users
- `tblapplication` - Birth certificate applications
- `tblapplicat` - Death certificate applications
- `tbllog` - Application logs

### Security Notes
- Change default passwords in production
- Enable SSL/HTTPS for production
- Validate and sanitize all user inputs
- Use prepared statements for database queries

## Support
For issues or questions, check the project documentation or contact the development team.