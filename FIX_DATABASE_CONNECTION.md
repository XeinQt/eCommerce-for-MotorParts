# Fix Database Connection Error

## Current Error
```
SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost' (using password: YES)
```

## Quick Fix Options

### Option 1: Use SQLite (Easiest - No MySQL Setup Needed)

1. Edit `.env` file:
```env
DB_CONNECTION=sqlite
# Comment out or remove these lines:
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=biol_db
# DB_USERNAME=root
# DB_PASSWORD=
```

2. Delete or rename `database/database.sqlite` if it exists (fresh start)

3. Run migrations:
```bash
php artisan migrate:fresh --seed
```

### Option 2: Fix MySQL Connection

#### Step 1: Check MySQL is Running
**Windows:**
- Open Services (Win+R, type `services.msc`)
- Find "MySQL" service
- Right-click > Start (if stopped)

**Linux/Mac:**
```bash
sudo systemctl status mysql
# or
sudo service mysql status
```

#### Step 2: Create Database Manually
```bash
# Login to MySQL
mysql -u root -p

# Create database
CREATE DATABASE IF NOT EXISTS biol_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Exit
EXIT;
```

#### Step 3: Update .env with Correct Password
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biol_db
DB_USERNAME=root
DB_PASSWORD=your_actual_mysql_password
```

#### Step 4: Test Connection
```bash
php artisan migrate:fresh --seed
```

### Option 3: Reset MySQL Root Password

If you forgot MySQL password:

**Windows:**
1. Stop MySQL service
2. Create `C:\mysql-init.txt`:
```
ALTER USER 'root'@'localhost' IDENTIFIED BY 'newpassword';
```
3. Start MySQL with:
```bash
mysqld --init-file=C:\mysql-init.txt
```

**Linux:**
```bash
sudo mysql
ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY 'newpassword';
FLUSH PRIVILEGES;
EXIT;
```

## After Fixing Connection

Run these commands in order:

```bash
# Clear all caches
php artisan config:clear
php artisan cache:clear

# Run migrations and seed
php artisan migrate:fresh --seed
```

## Verify Setup

After successful migration, verify:

```bash
php artisan tinker
```

Then in tinker:
```php
// Check users
User::count(); // Should return 2
User::where('email', 'admin')->first(); // Should return admin user
User::where('email', 'iuser')->first(); // Should return user

// Check products
Product::count(); // Should return 12
Product::first(); // Should return first product
```

## Common Issues

### Issue: "Unknown database 'biol_db'"
**Fix:** Create database first (see Option 2, Step 2)

### Issue: "Access denied"
**Fix:** 
- Check password in `.env`
- Verify MySQL user has permissions
- Try resetting password (Option 3)

### Issue: "Connection refused"
**Fix:**
- Start MySQL service
- Check if port 3306 is open
- Verify DB_HOST is correct

### Issue: Migration runs but seeder fails
**Fix:**
```bash
# Run seeder separately
php artisan db:seed
```

## Recommended: Use SQLite for Development

For development/testing, SQLite is easier:
- No MySQL setup needed
- No password management
- Works out of the box
- Perfect for local development

Just change `.env`:
```env
DB_CONNECTION=sqlite
```

Then run:
```bash
php artisan migrate:fresh --seed
```

