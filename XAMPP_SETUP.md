# XAMPP MySQL Setup for AutoHubs

## Step 1: Start XAMPP MySQL

1. Open **XAMPP Control Panel**
2. Click **Start** button next to **MySQL**
3. Wait until it shows "Running" (green)

## Step 2: Create Database

### Option A: Using phpMyAdmin (Easiest)

1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click on **"New"** in the left sidebar
3. Database name: `biol_db.sql`
4. Collation: `utf8mb4_unicode_ci`
5. Click **"Create"**

### Option B: Using MySQL Command Line

1. Open Command Prompt or Terminal
2. Navigate to XAMPP MySQL bin folder:
   ```bash
   cd C:\xampp\mysql\bin
   ```
3. Login to MySQL:
   ```bash
   mysql.exe -u root
   ```
4. Create database:
   ```sql
   CREATE DATABASE IF NOT EXISTS `biol_db.sql` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   EXIT;
   ```

## Step 3: Configure .env File

Edit your `.env` file and set:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biol_db.sql
DB_USERNAME=root
DB_PASSWORD=
```

**Note:** XAMPP MySQL root user usually has **NO password** (empty)

## Step 4: Run Migrations and Seed

```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

## What Gets Created

### Users:
- **Admin:** email=`admin`, password=`password`
- **User:** email=`iuser`, password=`password`

### Products (12 items):
1. Premium Synthetic Engine Oil 5W-30 - ₱1,299.00
2. Ceramic Brake Pads Set - ₱2,499.00
3. LED Headlight Bulbs H4 - ₱1,899.00
4. Air Filter Replacement - ₱599.00
5. Motorcycle Chain & Sprocket Kit - ₱3,299.00
6. Car Battery 12V 60Ah - ₱4,499.00
7. Spark Plugs Set (4 pcs) - ₱899.00
8. Windshield Wiper Blades Set - ₱799.00
9. Motorcycle Helmet Full Face - ₱3,499.00
10. Car Floor Mats Set (4 pcs) - ₱1,299.00
11. Oil Filter Premium Grade - ₱449.00
12. Motorcycle Exhaust System - ₱5,999.00

## Verify in phpMyAdmin

After running migrations, check in phpMyAdmin:
1. Select `biol_db.sql` database
2. You should see these tables:
   - users
   - products
   - carts
   - wishlists
   - orders
   - order_items
   - migrations
   - (and other Laravel tables)

3. Check data:
   - `users` table should have 2 rows (admin and user)
   - `products` table should have 12 rows

## Troubleshooting

### Error: "Access denied"
- Make sure MySQL is running in XAMPP
- Try password: `root` or leave empty
- Check if MySQL port is 3306

### Error: "Unknown database"
- Create database first (Step 2)

### Error: "Table already exists"
- Run: `php artisan migrate:fresh --seed`
- This will drop all tables and recreate them

