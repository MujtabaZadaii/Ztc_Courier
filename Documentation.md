# ZTC System Documentation

## Table of Contents

1. [System Overview](#system-overview)
2. [Architecture](#architecture)
3. [Database Design](#database-design)
4. [User Management](#user-management)
5. [Courier Management](#courier-management)
6. [Tracking System](#tracking-system)
7. [Admin Panel](#admin-panel)
8. [Agent Panel](#agent-panel)
9. [Email System](#email-system)
10. [API Reference](#api-reference)
11. [Security](#security)
12. [Deployment Guide](#deployment-guide)

## System Overview

ZTC (Zadaii Tracking Courier) is a comprehensive courier and logistics management system designed to handle end-to-end courier operations. The system supports multiple user roles, real-time tracking, and automated notifications.

### Key Components
- **Frontend**: Responsive web interface
- **Backend**: PHP-based server-side logic
- **Database**: MySQL for data persistence
- **Email System**: PHPMailer for notifications
- **Admin Panel**: Complete management interface
- **Agent Panel**: Field operation interface

## Architecture

### Technology Stack
```
Frontend Layer:
├── HTML5
├── CSS3 (Bootstrap 5.3)
├── JavaScript (ES6+)
├── AOS Animations
└── GSAP Animations

Backend Layer:
├── PHP 7.4+
├── MySQL 5.7+
├── PHPMailer
└── Session Management

Infrastructure:
├── Apache/Nginx
├── XAMPP/WAMP
└── SSL/TLS
```

### File Structure
```
Root Directory/
├── admin/                 # Admin panel
│   ├── dashboard.php
│   ├── manage_users.php
│   ├── manage_agents.php
│   └── includes/
├── agent/                 # Agent panel
│   ├── dashboard.php
│   ├── new_courier.php
│   └── includes/
├── database/              # Database files
│   ├── ztc_db.sql
│   └── ztc_courier_db.sql
├── includes/              # Shared includes
├── imges/                 # Image assets
├── PHPMailer-master/      # Email library
├── *.php                  # Main pages
└── connection.php         # DB connection
```

## Database Design

### Core Tables

#### users
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin', 'agent', 'customer'),
    status ENUM('active', 'inactive'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### couriers
```sql
CREATE TABLE couriers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tracking_id VARCHAR(20) UNIQUE,
    sender_name VARCHAR(100),
    sender_phone VARCHAR(20),
    sender_address TEXT,
    receiver_name VARCHAR(100),
    receiver_phone VARCHAR(20),
    receiver_address TEXT,
    package_weight DECIMAL(10,2),
    package_type VARCHAR(50),
    service_type VARCHAR(50),
    status ENUM('pending', 'in_transit', 'delivered'),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### branches
```sql
CREATE TABLE branches (
    id INT PRIMARY KEY AUTO_INCREMENT,
    branch_name VARCHAR(100),
    location VARCHAR(255),
    contact_person VARCHAR(100),
    phone VARCHAR(20),
    status ENUM('active', 'inactive')
);
```

## User Management

### Registration Process
1. User fills registration form
2. System validates input data
3. Password is hashed using `password_hash()`
4. OTP is generated and sent via email
5. User verifies OTP
6. Account is activated

### Login Process
1. User enters credentials
2. System validates against database
3. Session is created with user data
4. User is redirected based on role

### Role-Based Access Control
- **Admin**: Full system access
- **Agent**: Limited to courier operations
- **Customer**: Basic tracking and services

## Courier Management

### Creating New Courier
1. Agent/Admin fills courier form
2. System generates unique tracking ID
3. Courier details are saved to database
4. Email notification sent to sender
5. Status set to 'pending'

### Courier Status Flow
```
Pending → In Transit → Delivered
    ↓         ↓          ↓
  Created   Picked up   Completed
```

### Tracking ID Format
- Format: `ZTC-YYYYMMDD-XXXX`
- Example: `ZTC-20241201-0001`

## Tracking System

### Real-time Tracking
- Users can track shipments using tracking ID
- Status updates in real-time
- Location tracking (if GPS enabled)
- Delivery confirmation

### Status Updates
- **Pending**: Courier created, awaiting pickup
- **In Transit**: Package picked up, in delivery
- **Delivered**: Package successfully delivered

## Admin Panel

### Dashboard Features
- **Overview**: System statistics
- **Recent Activities**: Latest courier operations
- **Quick Actions**: Common admin tasks
- **Reports**: Analytics and insights

### User Management
- View all users
- Add new users
- Edit user details
- Deactivate users
- Role assignment

### Agent Management
- Manage agent accounts
- Assign branches
- Monitor performance
- Generate reports

### Branch Management
- Add new branches
- Edit branch details
- Assign agents
- Monitor branch performance

## Agent Panel

### Dashboard Features
- **My Couriers**: Agent's assigned couriers
- **Quick Actions**: Create new courier
- **Recent Activities**: Latest operations
- **Branch Reports**: Performance metrics

### Courier Operations
- Create new courier
- Edit courier details
- Update courier status
- Generate receipts
- Download reports

## Email System

### Configuration
```php
// email_config.php
$smtp_host = 'smtp.gmail.com';
$smtp_port = 587;
$smtp_username = 'your-email@gmail.com';
$smtp_password = 'your-app-password';
$smtp_secure = 'tls';
```

### Email Types
1. **Registration Confirmation**
2. **OTP Verification**
3. **Courier Status Updates**
4. **Delivery Notifications**
5. **Admin Notifications**

### Email Templates
- HTML templates for professional appearance
- Responsive design for mobile compatibility
- Branded with ZTC logo and colors

## API Reference

### Authentication Endpoints
```
POST /login.php
POST /register.php
POST /verify_otp.php
GET  /logout.php
```

### Courier Endpoints
```
GET  /track.php?tracking_id={id}
POST /new_courier.php
PUT  /edit_courier.php
DELETE /delete_courier.php
```

### Admin Endpoints
```
GET  /admin/dashboard.php
GET  /admin/manage_users.php
GET  /admin/manage_agents.php
GET  /admin/reports.php
```

## Security

### Authentication Security
- Password hashing using `password_hash()`
- Session-based authentication
- CSRF protection
- Rate limiting for login attempts

### Data Security
- SQL injection prevention with prepared statements
- XSS protection with input sanitization
- File upload validation
- Secure file permissions

### Session Security
- Secure session configuration
- Session timeout
- Session regeneration
- Secure cookie settings

## Deployment Guide

### Local Development Setup
1. Install XAMPP/WAMP
2. Clone project to htdocs
3. Import database
4. Configure connection.php
5. Start Apache and MySQL

### Production Deployment
1. **Server Requirements**
   - PHP 7.4+
   - MySQL 5.7+
   - Apache/Nginx
   - SSL certificate

2. **Deployment Steps**
   - Upload files to server
   - Configure database
   - Set file permissions
   - Configure email settings
   - Set up SSL
   - Configure backup system

3. **Security Checklist**
   - Remove development files
   - Secure database credentials
   - Configure firewall
   - Set up monitoring
   - Enable error logging

### Performance Optimization
- Enable PHP OPcache
- Configure MySQL query cache
- Optimize images
- Enable Gzip compression
- Use CDN for static assets

### Backup Strategy
- Daily database backups
- Weekly file backups
- Automated backup scripts
- Off-site backup storage

## Maintenance

### Regular Tasks
- Database optimization
- Log file cleanup
- Security updates
- Performance monitoring
- User feedback collection

### Troubleshooting
- Check error logs
- Verify database connectivity
- Test email functionality
- Monitor system resources
- Review security logs

---

**Documentation Version**: 1.0  
**Last Updated**: December 2024  
**Maintained by**: ZTC Development Team
