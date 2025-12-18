# Create Database: biol_db.sql

## Step 1: Start XAMPP MySQL
1. Open **XAMPP Control Panel**
2. Click **Start** next to **MySQL**
3. Wait until it shows "Running" (green)

## Step 2: Create Database

### Option A: Using phpMyAdmin (Recommended)

1. Open browser: `http://localhost/phpmyadmin`
2. Click **"New"** in the left sidebar
3. **Database name:** `biol_db.sql`
4. **Collation:** `utf8mb4_unicode_ci`
5. Click **"Create"**

**Note:** MySQL will create the database with the name `biol_db.sql` (including the .sql extension)

### Option B: Using MySQL Command Line

1. Open Command Prompt
2. Navigate to XAMPP MySQL:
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

**Important:** Use backticks `` `biol_db.sql` `` because the name contains a dot (.)

## Step 3: Verify .env Configuration

Your `.env` file should have:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biol_db.sql
DB_USERNAME=root
DB_PASSWORD=
```

## Step 4: Run Migrations and Seed

```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

## What Gets Saved

### Users Table:
- **Admin:** email=`admin`, password=`password`, role=`admin`
- **User:** email=`iuser`, password=`password`, role=`user`

### Products Table (12 items):
All automotive parts with complete information (name, price, category, quantity, description, status)

## Verify in phpMyAdmin

After running migrations:
1. Go to: `http://localhost/phpmyadmin`
2. Select **`biol_db.sql`** database
3. Check tables:
   - `users` → 2 rows
   - `products` → 12 rows

## Troubleshooting

### Error: "Unknown database 'biol_db.sql'"
- Make sure you created the database first (Step 2)
- Check database name spelling in phpMyAdmin

### Error: "Access denied"
- Make sure MySQL is running in XAMPP
- Check password in `.env` (usually empty for XAMPP)

### Database name with dot
MySQL allows database names with dots, but you may need to use backticks in SQL queries:
```sql
USE `biol_db.sql`;
SELECT * FROM `biol_db.sql`.users;
```


