#!/bin/bash

# Database Setup Script for Online Birth and Death Certificate System

echo "🗄️  Setting up Database for Online Birth and Death Certificate System..."

# Colors
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m'

# Check if MySQL is running
if ! pgrep -x "mysqld" > /dev/null; then
    echo -e "${YELLOW}⚠️  MySQL is not running. Starting MySQL...${NC}"
    sudo /Applications/XAMPP/xamppfiles/bin/mysqld_safe --datadir=/Applications/XAMPP/xamppfiles/var/mysql &
    sleep 5
fi

# Create database
echo "Creating database 'obcms_db'..."
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p'library123' -P 3307 -e "CREATE DATABASE IF NOT EXISTS obcms_db;" 2>/dev/null

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✅ Database created successfully${NC}"
else
    echo -e "${RED}❌ Failed to create database${NC}"
    exit 1
fi

# Import database structure and data
echo "Importing database structure and data..."
/Applications/XAMPP/xamppfiles/bin/mysql -u root -p'library123' -P 3307 obcms_db < database/obcms_db.sql 2>/dev/null

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✅ Database imported successfully${NC}"
else
    echo -e "${RED}❌ Failed to import database${NC}"
    exit 1
fi

echo ""
echo -e "${GREEN}🎉 Database setup complete!${NC}"
echo ""
echo "Database Details:"
echo "  Name: obcms_db"
echo "  Host: localhost"
echo "  Username: root"
echo "  Password: library123"
echo "  Port: 3307"
echo ""
echo "Access phpMyAdmin: http://localhost/phpmyadmin"