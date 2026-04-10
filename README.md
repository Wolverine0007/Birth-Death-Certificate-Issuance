# Online Birth and Death Certificate System

Developed an automated system to register births and deaths online, simplifying the process for citizens and improving data accuracy. The system generates certificates automatically and enables authorized personnel to manage data in real-time. Benefits include eliminating the need for in-person visits to government offices, particularly beneficial for remote areas.

**Tech Stack:** HTML, CSS, JavaScript, PHP, Apache, MySQL

## 🚀 Quick Start

### Prerequisites
- XAMPP installed on macOS
- Web browser

### Option 1: Automated Setup
```bash
# Run the complete setup
./setup.sh
```

### Option 2: Quick Run (if already set up)
```bash
# Just start the services
./run.sh
```

### Option 3: Database Only Setup
```bash
# Setup database only
./setup-database.sh
```

## 📋 Manual Setup Steps

1. **Start XAMPP Services**
   ```bash
   sudo /Applications/XAMPP/xamppfiles/bin/httpd -k start
   sudo /Applications/XAMPP/xamppfiles/bin/mysqld_safe --datadir=/Applications/XAMPP/xamppfiles/var/mysql &
   ```

2. **Setup Database**
   - Open phpMyAdmin: http://localhost/phpmyadmin
   - Create database: `obcms_db`
   - Import: `database/obcms_db.sql`

3. **Access the Application**
   - Homepage: http://localhost/Online-Birth-and-Death-Certificate-System%202/
   - User Panel: http://localhost/Online-Birth-and-Death-Certificate-System%202/user/login.php
   - Admin Panel: http://localhost/Online-Birth-and-Death-Certificate-System%202/admin/login.php

## 🔐 Default Login Credentials

**Admin:**
- Username: `admin`
- Password: `Test@123`

**Sample User:**
- Mobile: `8151044847`
- Password: `Test@123`

## 📁 Project Structure

```
├── admin/           # Admin panel
├── user/            # User panel  
├── database/        # SQL database file
├── css/            # Stylesheets
├── js/             # JavaScript files
├── img/            # Images
├── index.php       # Homepage
├── setup.sh        # Complete setup script
├── run.sh          # Quick run script
├── setup-database.sh # Database setup only
└── SETUP_GUIDE.md  # Detailed setup guide
```

## ✨ Features

### User Features
- User registration and login
- Apply for birth/death certificates
- Track application status
- Download certificates
- Profile management

### Admin Features
- Application management
- Certificate approval/rejection
- User management
- Reports generation
- System logs

## 🛠️ Troubleshooting

- **Database connection issues:** Check MySQL is running and credentials in `includes/dbconnection.php`
- **Apache not starting:** Ensure port 80 is available
- **Permission errors:** Run `chmod -R 755` on project directory

For detailed troubleshooting, see `SETUP_GUIDE.md`
