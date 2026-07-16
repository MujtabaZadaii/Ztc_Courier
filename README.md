<div align="center">
  <img src="https://ik.imagekit.io/pkblk8eqf/image-removebg-preview.png?updatedAt=1753609134766" alt="ZTC Courier Logo" width="250" />
  <h1>ZTC - Zadaii Tracking Courier</h1>
  <p><strong>A comprehensive, professional courier and logistics management system built with PHP, MySQL, and modern web technologies.</strong></p>
  
  <p>
    <img src="https://img.shields.io/badge/PHP-7.4+-blue.svg" alt="PHP Version">
    <img src="https://img.shields.io/badge/MySQL-5.7+-orange.svg" alt="MySQL Version">
    <img src="https://img.shields.io/badge/Bootstrap-5.3-purple.svg" alt="Bootstrap Version">
    <img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License">
  </p>
</div>

---

## 📦 Features

### 🚀 Core Services
- **Courier Services**: Support for express, standard, and international deliveries.
- **Logistics Solutions**: Efficient warehousing, inventory management, and distribution tracking.
- **Real-time Tracking**: Dynamic shipment tracking with live status updates.
- **Rate Calculator**: Smart shipping cost calculation based on distance and weight.
- **COD Services**: Dedicated Cash on Delivery options for both retail and corporate clients.

### 👥 User Management & Roles
- **Multi-Role System**: Built-in distinct roles for **Admin**, **Agent**, and **Customer**.
- **Secure Authentication**: OTP-based email verification upon registration and a secure login session system.
- **Custom Profiles**: Personal dashboard for customers to view and manage their activities.

### 🏢 Admin & Agent Hub
- **Admin Dashboard**: A powerful control panel to manage users, assign agents, create branches, and oversee all operational metrics.
- **Agent Interface**: A dedicated environment for agents to handle local branch couriers, update statuses, and generate branch-specific reports.
- **Receipts & Invoicing**: Auto-generated receipts and invoices for completed courier transactions.

---

## 🛠️ Technology Stack

- **Backend Logic**: PHP (7.4+)
- **Database**: MySQL (5.7+)
- **Frontend Design**: HTML5, CSS3, JavaScript (ES6), Bootstrap 5.3
- **Animations & UI**: Font Awesome 6.4.0, AOS Animation Library, GSAP
- **Mailing Service**: PHPMailer (Integrated for SMTP routing)

---

## 🚀 Step-by-Step Installation Guide

Setting up the ZTC Courier system on your local machine is simple. The easiest way to run this project is by using a local server environment like **XAMPP**.

### Step 1: Install XAMPP
If you don't have XAMPP installed, download and install it from [Apache Friends](https://www.apachefriends.org/index.html).

### Step 2: Clone the Repository
1. Open your terminal or command prompt.
2. Navigate to your XAMPP's `htdocs` directory:
   - On Windows: `cd C:\xampp\htdocs\`
   - On Mac: `cd /Applications/XAMPP/xamppfiles/htdocs/`
3. Clone the project using Git:
   ```bash
   git clone https://github.com/MujtabaZadaii/Ztc_Courier.git
   ```
   *(Alternatively, you can download the project as a ZIP file from GitHub and extract it directly into the `htdocs` folder, renaming it to `Ztc_Courier`.)*

### Step 3: Start the Local Server
1. Open the **XAMPP Control Panel**.
2. Click **Start** next to **Apache** and **MySQL**. (Ensure both modules turn green).

### Step 4: Setup the Database
1. Open your web browser and navigate to: `http://localhost/phpmyadmin/`
2. Click on the **New** button on the left sidebar to create a new database.
3. Enter `ztc_db` as the database name and click **Create**.
4. Select the newly created `ztc_db` database.
5. Go to the **Import** tab on the top menu.
6. Click **Choose File** and navigate to your cloned project folder:
   `htdocs/Ztc_Courier/database/ztc_courier_db.sql`
7. Scroll down and click the **Import** (or **Go**) button to upload the database schema.

### Step 5: Configure the Application
**1. Database Connection:**
Open `connection.php` in the root of the project using any code editor (like VS Code) and verify the credentials. Default XAMPP settings usually require no changes:
```php
$servername = "localhost";
$username = "root";       // Default XAMPP username is 'root'
$password = "";           // Default XAMPP password is empty
$dbname = "ztc_db";       // The database name we just created
```

**2. Email Notifications (Optional but recommended for OTPs):**
Open `email_config.php` and configure your SMTP credentials. You must use a valid Gmail account and an **App Password** (not your regular Gmail password):
```php
define('SMTP_USERNAME', 'your_email@gmail.com');
define('SMTP_PASSWORD', 'your_app_password'); // Generate via Google Account > Security > App Passwords
```

### Step 6: Launch the App! 🎉
You're all set! Open your browser and go to:
👉 **`http://localhost/Ztc_Courier/`**

> **💡 Pro Tip - Accessing the Admin Panel:**
> Once you register a new account through the website, it defaults to a 'Customer' role. To gain Admin privileges, open **phpMyAdmin**, locate your user record in the `users` table, and change your `role` column value from `customer` to `admin`. 

---

## 📖 Further Documentation

For advanced details regarding system architecture, API references, database relationships, and production deployment strategies, please refer to the [Documentation.md](Documentation.md) file included in this repository.

---

## 📄 License

This project is completely open-source and is licensed under the [MIT License](LICENSE). You are free to use, modify, and distribute it as you see fit.