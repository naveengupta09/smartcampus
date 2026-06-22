# Localhost Setup & Hosting Guide

This guide outlines the step-by-step procedure to set up and run the **Smart Campus Portal** on the localhost server of another computer using XAMPP.

---

## 📋 Prerequisites
Ensure the target computer has the following software installed:
1. **XAMPP Server**: Recommended version with **PHP 7.4 or 8.x** (MySQL/MariaDB & Apache are required).
2. **Web Browser**: Chrome, Edge, Firefox, or Safari.

---

## 🚀 Step-by-Step Setup

### Step 1: Copy Code Files
1. Copy the entire project folder (containing `index.php`, `admin/`, `config/`, etc.) from your computer.
2. Paste the folder into the target computer's XAMPP document root directory:
   * **Path on Windows**: `C:\xampp\htdocs\smartcampus`
   * *(Note: You can name the folder `smartcampus` or any name of your choice).*

### Step 2: Start Apache and MySQL
1. Open the **XAMPP Control Panel** on the target computer.
2. Click the **Start** buttons next to **Apache** and **MySQL**.
3. Ensure both services display a green highlight, indicating they are running successfully.

### Step 3: Run the Automatic Database Installer
We have implemented a dynamic, web-based database installer that sets up the database automatically:
1. Open your web browser.
2. Visit the following address:
   `http://localhost/smartcampus/import_database.php`
3. You will see a premium, light-themed setup screen:
   * **Host**: `localhost` (Default)
   * **Port**: `3306` (Default)
   * **Database Name**: `bcacollege` (Default)
   * **Username**: `root` (Default)
   * **Password**: *Leave blank* (Unless a password is set on XAMPP MySQL)
4. Click **Import Database & Save**.
5. The installer will:
   * Create the database `bcacollege` automatically if it doesn't exist.
   * Import all tables and default tables/seeder values from `database_import.sql`.
   * Create and write the configuration directly to a new `.env` file in the root folder.
   * Display a success screen containing your default admin login credentials.

---

## 🔑 Accessing the Website

Once installation completes, you can access the system at the following URLs:

### 🌐 Frontend Website
* **URL**: `http://localhost/smartcampus/`
* Includes the dynamic program details, syllabus grids, notices, facilities, and contact forms.

### 🛡️ Admin Dashboard
* **URL**: `http://localhost/smartcampus/admin/`
* **Default Admin Credentials**:
  * **Email**: `admin@letscraftfuture.com`
  * **Password**: `admin`

---

## 🛠️ Manual Alternative Setup (If Installer is Skipped)
If you prefer to configure the database manually:
1. Open `http://localhost/phpmyadmin` in your browser.
2. Create a new database named `bcacollege` with collation `utf8mb4_unicode_ci`.
3. Select the `bcacollege` database, go to the **Import** tab, upload the `database_import.sql` file from the project root, and click **Go**.
4. Duplicate the `.env.example` file in your project root, rename it to `.env`, and modify the credentials manually:
   ```env
   DB_CONNECTION="mysql"
   DB_HOST="localhost"
   DB_PORT="3306"
   DB_DATABASE="bcacollege"
   DB_USERNAME="root"
   DB_PASSWORD=""
   ```

---

## 🔍 Troubleshooting

* **Apache Port Conflict**: If Apache fails to start, it is usually because port `80` or `443` is occupied by another application (like Skype or IIS). Open XAMPP -> Config -> Apache (httpd.conf) and change `Listen 80` to `Listen 8080`. Then access the site via `http://localhost:8080/smartcampus/`.
* **Database Connection Failure**: If you see a database crash, double-check that MySQL is running in the XAMPP Control Panel and verify the credentials in the `.env` file match the server parameters.
