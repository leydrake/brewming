# XAMPP Setup Guide for Cat Cafe

Quick setup instructions specifically for XAMPP users.

## Prerequisites
- XAMPP installed (usually at `C:\xampp`)
- PHP, MySQL, and Apache running in XAMPP Control Panel

## Step-by-Step Setup

### 1. Start XAMPP Services
1. Open **XAMPP Control Panel**
2. Click **Start** for both **Apache** and **MySQL**
3. Wait until both show green "Running" status

### 2. Import Database (Using phpMyAdmin - Easiest Method)

1. Open your browser and go to: **http://localhost/phpmyadmin**

2. Click on the **"Import"** tab at the top

3. Click **"Choose File"** button

4. Navigate to your project folder and select:
   ```
   C:\Users\drans\Desktop\Developments\brewming\sql\schema.sql
   ```

5. Scroll down and click the **"Go"** button at the bottom

6. You should see a success message: "Import has been successfully finished"

7. You'll now see the `catcafe` database in the left sidebar with 4 tables:
   - users
   - menu_items
   - cats
   - messages

### 3. Set Up Password Hash

**Option A: Using the setup script (Recommended)**

Since PHP might not be in your PATH, use XAMPP's PHP directly:
```powershell
C:\xampp\php\php.exe sql/setup_admin.php
```

Or if you've added XAMPP PHP to your PATH:
```powershell
php sql/setup_admin.php
```

**Option B: Manual SQL Update**
1. Go to phpMyAdmin (http://localhost/phpmyadmin)
2. Click on `catcafe` database
3. Click on `users` table
4. Click "Edit" on the admin row
5. Generate a hash by running in PowerShell:
   ```powershell
   php -r "echo password_hash('Admin123!', PASSWORD_DEFAULT);"
   ```
6. Copy the generated hash and paste it in the `password_hash` field
7. Click "Go" to save

### 4. Configure Database Connection

Edit `app/config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // XAMPP default is empty
define('DB_NAME', 'catcafe');
```

### 5. Set Up Web Server

**Method 1: Copy to htdocs (Simplest)**
1. Copy your entire project folder to: `C:\xampp\htdocs\catcafe`
2. Access via: http://localhost/catcafe/public

**Method 2: Create Virtual Host (More Professional)**
1. Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
2. Add this configuration:
   ```apache
   <VirtualHost *:80>
       DocumentRoot "C:/Users/drans/Desktop/Developments/brewming/public"
       ServerName catcafe.local
       <Directory "C:/Users/drans/Desktop/Developments/brewming/public">
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```
3. Edit `C:\Windows\System32\drivers\etc\hosts` (as Administrator)
4. Add this line:
   ```
   127.0.0.1    catcafe.local
   ```
5. Restart Apache in XAMPP
6. Access via: http://catcafe.local

**Method 3: Use PHP Built-in Server (Quick Testing)**
```powershell
cd C:\Users\drans\Desktop\Developments\brewming\public
php -S localhost:8000
```
Access via: http://localhost:8000

### 6. Test Your Setup

1. Visit: http://localhost/catcafe/public (or your chosen URL)
2. You should see the Cat Cafe homepage
3. Try logging in at: http://localhost/catcafe/public/login.php
   - Email: `admin@catcafe.com`
   - Password: `Admin123!`

### Troubleshooting

**Database connection errors:**
- Make sure MySQL is running in XAMPP
- Check that `DB_PASS` in `db.php` matches your MySQL root password (usually empty for XAMPP)
- Verify database name is `catcafe`

**404 errors:**
- Make sure Apache is running
- Check the URL path (should end with `/public`)
- Verify file paths in your configuration

**Login not working:**
- Run `php sql/setup_admin.php` to generate the correct password hash
- Check that the hash was updated in the database

**PHP errors:**
- Make sure you're using PHP 7.4 or higher
- Check XAMPP PHP version: `php -v`

## Default XAMPP Settings
- MySQL Port: 3306
- Apache Port: 80
- phpMyAdmin: http://localhost/phpmyadmin
- MySQL User: root
- MySQL Password: (usually empty/blank)

Happy coding! 🐱☕

