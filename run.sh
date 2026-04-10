#!/bin/bash

# Quick Run Script for Online Birth and Death Certificate System

echo "🚀 Starting Online Birth and Death Certificate System..."

# Colors
GREEN='\033[0;32m'
BLUE='\033[0;34m'
NC='\033[0m'

# Start XAMPP services
echo "Starting XAMPP services..."
sudo /Applications/XAMPP/xamppfiles/bin/httpd -k start 2>/dev/null
sudo /Applications/XAMPP/xamppfiles/bin/mysqld_safe --datadir=/Applications/XAMPP/xamppfiles/var/mysql &

sleep 3

echo ""
echo -e "${GREEN}✅ Services Started!${NC}"
echo ""
echo -e "${BLUE}📱 Access URLs:${NC}"
echo "   Main Site: http://localhost/Online-Birth-and-Death-Certificate-System%202/"
echo "   User Panel: http://localhost/Online-Birth-and-Death-Certificate-System%202/user/login.php"
echo "   Admin Panel: http://localhost/Online-Birth-and-Death-Certificate-System%202/admin/login.php"
echo ""
echo -e "${BLUE}🔑 Default Credentials:${NC}"
echo "   Admin: admin / Test@123"
echo "   User: 8151044847 / Test@123"
echo ""
echo "Press Ctrl+C to stop services"

# Keep script running
while true; do
    sleep 1
done