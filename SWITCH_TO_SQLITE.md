# Switch to SQLite - Quick Fix

Since MySQL connection is failing, here's how to quickly switch to SQLite:

## Step 1: Edit .env File

Open `.env` and change:

**FROM:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biol_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

**TO:**
```env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=biol_db
# DB_USERNAME=root
# DB_PASSWORD=
```

## Step 2: Create SQLite Database File

The database file will be created automatically, but you can ensure the directory exists:

```bash
# Windows PowerShell
New-Item -ItemType Directory -Force -Path "database"
```

Or just run the migration - it will create the file automatically.

## Step 3: Clear Config Cache

```bash
php artisan config:clear
php artisan cache:clear
```

## Step 4: Run Migrations and Seed

```bash
php artisan migrate:fresh --seed
```

## That's It!

SQLite will create `database/database.sqlite` automatically and populate it with:
- ✅ Admin account (email: `admin`, password: `password`)
- ✅ User account (email: `iuser`, password: `password`)
- ✅ 12 automotive products

## Verify Data

```bash
php artisan tinker
```

Then:
```php
User::count(); // Should return 2
Product::count(); // Should return 12
User::where('email', 'admin')->first();
Product::first();
```

## Advantages of SQLite

- ✅ No MySQL setup needed
- ✅ No password management
- ✅ Works immediately
- ✅ Perfect for development
- ✅ Single file database (easy backup)

## Switch Back to MySQL Later

When you're ready to use MySQL:
1. Create the database: `CREATE DATABASE biol_db;`
2. Update `.env` with MySQL credentials
3. Run: `php artisan migrate:fresh --seed`

