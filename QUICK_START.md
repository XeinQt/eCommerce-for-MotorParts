# AutoHubs Quick Start Guide

## Database Setup

### Step 1: Configure Database

Edit your `.env` file and set:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biol_db
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

### Step 2: Create Database

**Option A: Using MySQL Command Line**
```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS biol_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

**Option B: Using SQL Script**
```bash
mysql -u root -p < create-database.sql
```

**Option C: Using phpMyAdmin or MySQL Workbench**
- Open phpMyAdmin or MySQL Workbench
- Create a new database named `biol_db`
- Set collation to `utf8mb4_unicode_ci`

### Step 3: Run Migrations and Seeders

```bash
php artisan migrate:fresh
php artisan db:seed
```

Or run both in one command:
```bash
php artisan migrate:fresh --seed
```

## Login Credentials

After setup, use these credentials:

### Admin Account
- **Email:** `admin`
- **Password:** `password`
- **Access:** Admin Dashboard, Product Management, Orders, Reports

### User Account
- **Email:** `iuser`
- **Password:** `password`
- **Access:** User Dashboard, Shopping Cart, Wishlist, Orders

## Start the Application

```bash
php artisan serve
```

Then visit: `http://localhost:8000`

## What's Included

- ✅ Database `biol_db` created
- ✅ All tables migrated (users, products, carts, wishlists, orders, etc.)
- ✅ Admin account created
- ✅ User account created
- ✅ 12 automotive products seeded

## Troubleshooting

**If migrations fail:**
```bash
php artisan config:clear
php artisan cache:clear
php artisan migrate:fresh --seed
```

**If you get database connection errors:**
- Verify MySQL is running
- Check `.env` database credentials
- Ensure database `biol_db` exists

**To reset everything:**
```bash
php artisan migrate:fresh --seed
```

This will drop all tables and recreate them with fresh data.
