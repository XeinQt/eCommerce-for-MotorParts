# Quick XAMPP MySQL Setup

## Step 1: Start XAMPP MySQL
1. Open **XAMPP Control Panel**
2. Click **Start** next to **MySQL**
3. Wait for it to show "Running" (green)

## Step 2: Create Database in phpMyAdmin
1. Open browser: `http://localhost/phpmyadmin`
2. Click **"New"** (left sidebar)
3. Database name: `biol_db.sql`
4. Collation: `utf8mb4_unicode_ci`
5. Click **"Create"**

## Step 3: Update .env File

Edit `.env` and change to:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biol_db.sql
DB_USERNAME=root
DB_PASSWORD=
```

**Important:** Leave `DB_PASSWORD=` empty (XAMPP root has no password by default)

## Step 4: Run Commands

```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

## What Will Be Saved to Database

### 👤 Users Table (2 accounts):
1. **Admin Account**
   - Email: `admin`
   - Password: `password`
   - Role: `admin`

2. **User Account**
   - Email: `iuser`
   - Password: `password`
   - Role: `user`

### 🚗 Products Table (12 items):

| # | Product Name | Price | Category | Quantity |
|---|-------------|-------|----------|----------|
| 1 | Premium Synthetic Engine Oil 5W-30 | ₱1,299.00 | Engine & Lubricants | 50 |
| 2 | Ceramic Brake Pads Set | ₱2,499.00 | Brake System | 75 |
| 3 | LED Headlight Bulbs H4 | ₱1,899.00 | Lighting | 40 |
| 4 | Air Filter Replacement | ₱599.00 | Filters | 35 |
| 5 | Motorcycle Chain & Sprocket Kit | ₱3,299.00 | Motorcycle Parts | 60 |
| 6 | Car Battery 12V 60Ah | ₱4,499.00 | Electrical | 30 |
| 7 | Spark Plugs Set (4 pcs) | ₱899.00 | Engine & Lubricants | 45 |
| 8 | Windshield Wiper Blades Set | ₱799.00 | Accessories | 55 |
| 9 | Motorcycle Helmet Full Face | ₱3,499.00 | Safety Gear | 38 |
| 10 | Car Floor Mats Set (4 pcs) | ₱1,299.00 | Interior Accessories | 65 |
| 11 | Oil Filter Premium Grade | ₱449.00 | Filters | 42 |
| 12 | Motorcycle Exhaust System | ₱5,999.00 | Motorcycle Parts | 28 |

### 📊 All Tables Created:
- ✅ users
- ✅ products
- ✅ carts
- ✅ wishlists
- ✅ orders
- ✅ order_items
- ✅ migrations
- ✅ password_reset_tokens
- ✅ sessions
- ✅ cache
- ✅ jobs

## Verify in phpMyAdmin

After running migrations:
1. Go to: `http://localhost/phpmyadmin`
2. Select `biol_db.sql` database
3. Check:
   - `users` table → Should have 2 rows
   - `products` table → Should have 12 rows

## If Password Error

If you get "Access denied", try:
1. Leave password empty: `DB_PASSWORD=`
2. Or try: `DB_PASSWORD=root`
3. Or reset XAMPP MySQL password

