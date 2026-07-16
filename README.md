<div align="center">
  <img src="https://ik.imagekit.io/pkblk8eqf/image-removebg-preview.png?updatedAt=1753609134766" alt="ZTC Courier Logo" width="200" />
  <h1>ZTC - Zadaii Tracking Courier</h1>
  <p>A comprehensive courier and logistics management system built with PHP, MySQL, and modern web technologies.</p>
</div>

---

## 📦 Features

### 🚀 Core Services
- **Courier Services**: Express, standard, and international delivery.
- **Logistics Solutions**: Warehousing, inventory management, and distribution.
- **Real-time Tracking**: Shipment tracking with real-time status updates.
- **Rate Calculator**: Dynamic shipping cost calculation.
- **COD Services**: Cash on delivery support for retail and corporate clients.

### 👥 User Management
- **User Registration**: Secure registration with OTP email verification.
- **Multi-role System**: Defined roles for Admin, Agent, and Customer.
- **Profile Management**: Profile customization and secure session handling.

### 🏢 Admin Features
- **Dashboard**: Comprehensive admin dashboard for an overview of all operations.
- **Management Hub**: Manage users, agents, branches, and monitor activity.
- **Courier Management**: Oversee shipments, create/edit tracking details.
- **Reports & Receipts**: Generate detailed branch reports and manage receipts.

### 👨‍💼 Agent Features
- **Agent Dashboard**: Dedicated interface for branch agents.
- **Operations**: Create, manage, and update local shipments.
- **Branch Reports**: Generate branch-specific performance reports.

---

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5.3
- **Libraries**: Font Awesome 6.4.0, AOS Animation, GSAP, PHPMailer
- **Server**: Apache/Nginx (XAMPP compatible)

---

## 📋 Prerequisites

Ensure you have the following installed on your local development environment:
- **PHP 7.4** or higher
- **MySQL 5.7** or higher
- **Apache/Nginx** web server (via XAMPP, WAMP, or LAMP stack)
- Modern web browser

---

## 🚀 Installation

1. **Clone the repository** to your local web server directory:
   ```bash
   git clone https://github.com/MujtabaZadaii/Ztc_Courier.git
   ```
   *For XAMPP users, place the folder in `C:/xampp/htdocs/`.*

2. **Database Setup**:
   - Open phpMyAdmin (e.g., `http://localhost/phpmyadmin`)
   - Create a new database named `ztc_db`
   - Import the provided database schema: `database/ztc_courier_db.sql`

3. **Database Configuration**:
   - Open `connection.php` and verify the database credentials:
     ```php
     $servername = "localhost";
     $username = "root";       // Your MySQL username
     $password = "";           // Your MySQL password
     $dbname = "ztc_db";       // Database name
     ```

4. **Email Configuration (Optional but Recommended)**:
   - For OTP and notifications, open `email_config.php`.
   - Update the placeholder SMTP settings with your actual email credentials.
     ```php
     define('SMTP_USERNAME', 'your_email@gmail.com');
     define('SMTP_PASSWORD', 'your_app_password');
     ```
   *Note: Never commit your actual email passwords to version control.*

5. **Run the Application**:
   - Open your browser and navigate to: `http://localhost/Ztc_Courier/` (or the respective folder name).

---

## 📖 Documentation

For detailed system architecture, API reference, and deployment strategies, please refer to [Documentation.md](Documentation.md) included in this repository.

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.