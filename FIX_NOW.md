# Fix Database Connection - Quick Steps

## The Problem
MySQL connection is failing with: `Access denied for user 'root'@'localhost'`

## Solution 1: Switch to SQLite (EASIEST - 2 minutes)

### Step 1: Edit .env file
Open `.env` in your editor and find these lines:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biol_db
DB_USERNAME=root
DB_PASSWORD=
```

**Change to:**
```env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=biol_db
# DB_USERNAME=root
# DB_PASSWORD=
```

### Step 2: Run commands
```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

**Done!** Database will be populated with all data.

---

## Solution 2: Fix MySQL Password

### Step 1: Find your MySQL password
- Check if you have MySQL installed
- Try common passwords: (empty), `root`, `password`, `123456`
- Or reset MySQL password

### Step 2: Update .env
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biol_db
DB_USERNAME=root
DB_PASSWORD=your_actual_password_here
```

### Step 3: Create database
```sql
CREATE DATABASE IF NOT EXISTS biol_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 4: Run commands
```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

---

## Recommended: Use SQLite

SQLite is perfect for development:
- ✅ No setup needed
- ✅ No password issues
- ✅ Works immediately
- ✅ Single file (easy backup)

Just change `DB_CONNECTION=sqlite` in `.env` and run the commands!

