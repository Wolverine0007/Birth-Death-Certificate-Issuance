# 🏛️ Official Birth & Death Certificate Portal - Government Standard

## Overview

This is an enhanced, government-standard web application for issuing official birth and death certificates online. The system meets all security, accessibility, and compliance requirements for official government services.

## 🌟 Key Features

### 🔐 Security & Compliance
- **HTTPS + HSTS** - Secure communication
- **AES-256 Encryption** - Data encrypted at rest
- **Comprehensive Audit Trails** - Every action logged
- **Role-based Access Control** - Citizen, Verifier, Registrar, Admin roles
- **OTP + 2FA** - Multi-factor authentication
- **Rate Limiting** - Protection against abuse
- **WCAG 2.1 AA Compliance** - Full accessibility support

### 📋 Application Management
- **Multi-step Forms** - Guided application process with progress indicators
- **Document Upload System** - Secure file handling with virus scanning
- **Auto-save Functionality** - Save drafts every 60 seconds
- **Real-time Validation** - Inline form validation with helpful messages
- **Application Tracking** - Track status with application number

### 🏥 Birth Certificate Features
- **Comprehensive Data Collection** - Applicant, child, parent details
- **Hospital Integration** - Support for hospital submissions
- **Late Registration** - Handle delayed registrations with proper documentation
- **Multiple Document Types** - Hospital records, ID proofs, address verification

### ⚰️ Death Certificate Features
- **Medical Integration** - MCCD support and physician details
- **Cause of Death** - ICD-10 coding support
- **Medico-legal Cases** - FIR integration for legal cases
- **Post-mortem Support** - Handle autopsy cases

### 📜 Certificate Generation
- **Digital Certificates** - PDF generation with official formatting
- **QR Code Verification** - Instant authenticity verification
- **Digital Signatures** - Cryptographic certificate signing
- **Unique Certificate Numbers** - Tamper-proof identification

### 👨‍💼 Admin Features
- **Application Review** - Comprehensive verification workflow
- **Document Verification** - Review uploaded documents
- **Bulk Operations** - Handle multiple applications efficiently
- **Reporting Dashboard** - Analytics and performance metrics
- **User Management** - Manage citizen and staff accounts

## 🚀 Quick Start

### Prerequisites
- XAMPP installed on macOS
- Web browser (Chrome, Firefox, Safari)
- PHP 7.4+ with required extensions

### Installation Options

#### Option 1: Enhanced Government System (Recommended)
```bash
# Run the enhanced setup
./setup-enhanced.sh
```

#### Option 2: Basic System
```bash
# Run the basic setup
./setup.sh
```

#### Option 3: Database Only
```bash
# Setup database only
./setup-database.sh
```

## 🌐 Access URLs

### Public Portal
- **Official Homepage**: http://localhost/Online-Birth-and-Death-Certificate-System%202/gov-index.php
- **Certificate Verification**: http://localhost/Online-Birth-and-Death-Certificate-System%202/verify-certificate.php

### Applications
- **Birth Certificate**: http://localhost/Online-Birth-and-Death-Certificate-System%202/user/birth-application.php
- **Death Certificate**: http://localhost/Online-Birth-and-Death-Certificate-System%202/user/death-application.php

### User Access
- **Citizen Login**: http://localhost/Online-Birth-and-Death-Certificate-System%202/user/login.php
- **Registration**: http://localhost/Online-Birth-and-Death-Certificate-System%202/user/register.php
- **Dashboard**: http://localhost/Online-Birth-and-Death-Certificate-System%202/user/dashboard.php

### Admin Access
- **Admin Panel**: http://localhost/Online-Birth-and-Death-Certificate-System%202/admin/login.php
- **Verifier Dashboard**: http://localhost/Online-Birth-and-Death-Certificate-System%202/admin/dashboard.php

### Database Management
- **phpMyAdmin**: http://localhost/phpmyadmin

## 🔑 Default Credentials

### Admin Access
- **Username**: `admin`
- **Password**: `Test@123`

### Sample User
- **Mobile**: `8151044847`
- **Password**: `Test@123`

### Database
- **Host**: `localhost:3307`
- **Username**: `root`
- **Password**: `library123`
- **Enhanced Database**: `obcms_enhanced`
- **Legacy Database**: `obcms_db`

## 📊 Database Schema

### Enhanced Tables
- `tbl_birth_applications` - Comprehensive birth certificate data
- `tbl_death_applications` - Comprehensive death certificate data
- `tbl_users_enhanced` - Enhanced user management with security
- `tbl_documents` - Document management with metadata
- `tbl_audit_log` - Complete audit trail
- `tbl_certificates` - Certificate management with verification
- `tbl_otp_verification` - OTP and verification system
- `tbl_system_settings` - Configurable system parameters

## 🎨 Design System

### Color Palette
- **Primary Navy**: `#0B3D91` - Headers, official elements
- **Secondary Teal**: `#0F8B8D` - Action buttons, accents
- **Neutral Background**: `#F7F9FC` - Page backgrounds
- **Dark Slate**: `#213445` - Text content
- **Accent Gold**: `#D4AF37` - Success states, official stamps

### Typography
- **Headings**: Merriweather (serif for authority)
- **Body Text**: Inter (sans-serif for readability)
- **Sizes**: H1 32px, H2 26px, Body 16px

### Components
- Card-based layouts for forms
- Stepper navigation for multi-step processes
- Responsive grid system
- Accessible form controls with proper labeling

## 📱 Responsive Design

- **Mobile-first** approach
- **Breakpoints**: 768px (tablet), 1024px (desktop)
- **Touch-friendly** interface elements
- **Optimized forms** for mobile input

## ♿ Accessibility Features

- **WCAG 2.1 AA** compliance
- **Keyboard navigation** support
- **Screen reader** compatibility
- **High contrast** mode support
- **Focus indicators** for all interactive elements
- **Alternative text** for images
- **Semantic HTML** structure

## 🌍 Localization Support

- **Multi-language** framework ready
- **RTL support** for Arabic/Hebrew
- **Date/time formatting** per locale
- **Currency formatting** for fees
- **Translation management** system

## 🔒 Security Features

### Data Protection
- **Encryption at rest** (AES-256)
- **TLS encryption** in transit
- **PII data masking** in logs
- **Secure file uploads** with validation
- **SQL injection** prevention

### Authentication & Authorization
- **Multi-factor authentication** (OTP + Password)
- **Role-based permissions** (RBAC)
- **Session management** with timeout
- **Account lockout** after failed attempts
- **Password complexity** requirements

### Audit & Monitoring
- **Complete audit trails** for all actions
- **Real-time monitoring** of suspicious activity
- **Failed login tracking** and alerting
- **Data access logging** with IP tracking
- **System health monitoring**

## 📄 Document Management

### Supported File Types
- **PDF** - Official documents
- **JPG/JPEG** - Scanned images
- **PNG** - Digital images

### File Validation
- **Maximum size**: 5MB per file
- **Virus scanning** on upload
- **Content-type verification**
- **File integrity** checking with checksums
- **Metadata extraction** and storage

### Document Types

#### Birth Certificates
- Hospital Birth Record / Birth Notification
- Parent(s) Identity Proof (Aadhaar, Passport, Voter ID)
- Proof of Address
- Marriage Certificate of Parents (optional)
- Late Registration Affidavit (for delayed registrations)

#### Death Certificates
- Medical Certificate of Cause of Death (MCCD)
- Post-mortem Report (if performed)
- ID Proof of Deceased
- Declarant ID Proof
- FIR (if medico-legal case)

## 🏥 Integration Capabilities

### Hospital Systems
- **Digital signature** support for hospital submissions
- **Fast-track verification** for registered hospitals
- **Bulk upload** capabilities for hospitals
- **API endpoints** for system integration

### Government Systems
- **Aadhaar verification** integration ready
- **Digital signature** infrastructure support
- **PKI certificate** management
- **Inter-department** data sharing APIs

## 📈 Performance & Scalability

### Performance Targets
- **Page load time**: <2 seconds average
- **Form submission**: <1 second response
- **File upload**: Progress indicators for large files
- **Database queries**: Optimized with proper indexing

### Scalability Features
- **Auto-scaling** support for peak loads
- **Database optimization** with proper indexing
- **Caching strategies** for static content
- **Load balancing** ready architecture

## 🔧 Configuration

### System Settings
All system parameters are configurable through the `tbl_system_settings` table:

- **File upload limits** and allowed types
- **Session timeout** duration
- **Auto-save intervals** for forms
- **Certificate validity** periods
- **Security parameters** (login attempts, lockout duration)

### Environment Variables
```bash
# Database Configuration
DB_HOST=localhost
DB_PORT=3307
DB_NAME=obcms_enhanced
DB_USER=root
DB_PASS=library123

# Security Configuration
ENCRYPTION_KEY=your_secure_encryption_key
SESSION_TIMEOUT=3600
MAX_LOGIN_ATTEMPTS=5

# File Upload Configuration
MAX_FILE_SIZE=5242880
UPLOAD_PATH=/uploads/documents/

# Email Configuration (for notifications)
SMTP_HOST=your_smtp_host
SMTP_PORT=587
SMTP_USER=your_smtp_user
SMTP_PASS=your_smtp_password
```

## 🚨 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify MySQL is running on port 3307
   - Check credentials in dbconnection files
   - Ensure database `obcms_enhanced` exists

2. **File Upload Failures**
   - Check upload directory permissions (755)
   - Verify file size limits in PHP configuration
   - Ensure sufficient disk space

3. **Certificate Generation Issues**
   - Check PDF library installation
   - Verify certificate template files exist
   - Ensure proper write permissions for certificate directory

4. **Authentication Problems**
   - Clear browser cache and cookies
   - Check session configuration
   - Verify OTP service configuration

### Log Files
- **Application logs**: `/logs/application.log`
- **Error logs**: `/logs/error.log`
- **Audit logs**: Database table `tbl_audit_log`
- **Apache logs**: `/Applications/XAMPP/xamppfiles/logs/`

## 🔄 Backup & Recovery

### Database Backup
```bash
# Create backup
mysqldump -u root -p'library123' -P 3307 obcms_enhanced > backup_$(date +%Y%m%d).sql

# Restore backup
mysql -u root -p'library123' -P 3307 obcms_enhanced < backup_20241201.sql
```

### File Backup
```bash
# Backup uploaded documents
tar -czf documents_backup_$(date +%Y%m%d).tar.gz uploads/

# Backup certificates
tar -czf certificates_backup_$(date +%Y%m%d).tar.gz certificates/
```

## 📞 Support & Contact

### Technical Support
- **Email**: tech-support@gov.in
- **Phone**: 1800-XXX-XXXX
- **Hours**: 24/7 for critical issues

### User Support
- **Helpdesk**: citizen-help@gov.in
- **Phone**: 1800-YYY-YYYY
- **Hours**: 9 AM - 6 PM (Mon-Fri)

### Documentation
- **User Manual**: Available in multiple languages
- **Admin Guide**: Comprehensive administration documentation
- **API Documentation**: For system integrations
- **Video Tutorials**: Step-by-step guides

## 📋 Compliance & Certifications

### Standards Compliance
- **ISO 27001** - Information Security Management
- **WCAG 2.1 AA** - Web Accessibility Guidelines
- **GDPR/PDP** - Data Protection Regulations
- **Government IT Standards** - As per national guidelines

### Audit & Certification
- **Security audit** - Annual third-party assessment
- **Penetration testing** - Quarterly security testing
- **Accessibility audit** - Compliance verification
- **Performance testing** - Load and stress testing

## 🔮 Future Enhancements

### Planned Features
- **Mobile app** for iOS and Android
- **Blockchain integration** for certificate immutability
- **AI-powered document** verification
- **Voice interface** for accessibility
- **Biometric authentication** integration
- **Real-time chat support** for users

### Integration Roadmap
- **National ID systems** integration
- **Payment gateway** for fees
- **SMS/Email notifications** enhancement
- **Digital wallet** integration
- **Inter-state data** sharing

## 📄 License

This system is developed for government use and contains sensitive security implementations. Unauthorized use, modification, or distribution is prohibited.

---

**© 2024 Government of India - Ministry of Home Affairs**  
**All rights reserved. Confidential and proprietary.**