#!/bin/bash

# Online Birth and Death Certificate System Setup Script
# This script sets up and runs the project on macOS with XAMPP

echo "=== Online Birth and Death Certificate System Setup ==="
echo "Tech Stack: HTML, CSS, JavaScript, PHP, Apache, MySQL"
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if XAMPP is installed
check_xampp() {
    if [ ! -d "/Applications/XAMPP" ]; then
        print_error "XAMPP is not installed. Please install XAMPP first."
        echo "Download from: https://www.apachefriends.org/download.html"
        exit 1
    fi
    print_status "XAMPP installation found"
}

# Start XAMPP services
start_xampp() {
    print_status "Starting XAMPP services..."
    
    # Start Apache
    sudo /Applications/XAMPP/xamppfiles/bin/httpd -k start 2>/dev/null
    if [ $? -eq 0 ]; then
        print_status "Apache server started successfully"
    else
        print_warning "Apache may already be running or failed to start"
    fi
    
    # Start MySQL
    sudo /Applications/XAMPP/xamppfiles/bin/mysqld_safe --datadir=/Applications/XAMPP/xamppfiles/var/mysql &
    sleep 3
    print_status "MySQL server started"
}

# Setup database
setup_database() {
    print_status "Setting up database..."
    
    # Check if database exists
    DB_EXISTS=$(/Applications/XAMPP/xamppfiles/bin/mysql -u root -p'library123' -P 3307 -e "SHOW DATABASES LIKE 'obcms_db';" 2>/dev/null | grep obcms_db)
    
    if [ -z "$DB_EXISTS" ]; then
        print_status "Creating database and importing data..."
        /Applications/XAMPP/xamppfiles/bin/mysql -u root -p'library123' -P 3307 -e "CREATE DATABASE obcms_db;" 2>/dev/null
        /Applications/XAMPP/xamppfiles/bin/mysql -u root -p'library123' -P 3307 obcms_db < database/obcms_db.sql 2>/dev/null
        
        if [ $? -eq 0 ]; then
            print_status "Database setup completed successfully"
        else
            print_error "Database setup failed. Please check MySQL credentials."
            exit 1
        fi
    else
        print_status "Database 'obcms_db' already exists"
    fi
}

# Update database configuration
update_db_config() {
    print_status "Database configuration already updated"
}

# Check project permissions
check_permissions() {
    print_status "Setting proper permissions..."
    chmod -R 755 .
    print_status "Permissions set"
}

# Display access information
show_access_info() {
    echo ""
    echo "=== PROJECT SETUP COMPLETE ==="
    echo ""
    print_status "Access URLs:"
    echo "  Main Website: http://localhost/Online-Birth-and-Death-Certificate-System%202/"
    echo "  User Panel:   http://localhost/Online-Birth-and-Death-Certificate-System%202/user/login.php"
    echo "  Admin Panel:  http://localhost/Online-Birth-and-Death-Certificate-System%202/admin/login.php"
    echo ""
    print_status "Default Login Credentials:"
    echo "  Admin:"
    echo "    Username: admin"
    echo "    Password: Test@123"
    echo ""
    echo "  User (Sample):"
    echo "    Mobile: 8151044847"
    echo "    Password: Test@123"
    echo ""
    print_status "Database Access:"
    echo "  phpMyAdmin: http://localhost/phpmyadmin"
    echo "  Database: obcms_db"
    echo "  Username: root"
    echo "  Password: library123"
    echo "  Port: 3307"
    echo ""
}

# Main execution
main() {
    check_xampp
    start_xampp
    update_db_config
    setup_database
    check_permissions
    show_access_info
}

# Run main function
main