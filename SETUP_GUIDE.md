# Laravel Application Setup Guide

## ✅ Issues Fixed

### 1. Database Configuration
- **Problem**: The application was configured to use MySQL with database name `antiga_db`, but the database didn't exist.
- **Solution**: Changed database configuration to use SQLite (simpler, no setup required).
- **Status**: ✅ Fixed - All migrations have been run successfully.

### 2. Storage Link
- **Problem**: Public storage link was not created, which would prevent file uploads from working.
- **Solution**: Created the storage symbolic link.
- **Status**: ✅ Fixed

### 3. Database Migrations
- **Problem**: One migration was pending (products table).
- **Solution**: Ran all pending migrations.
- **Status**: ✅ Fixed - All 4 migrations completed:
  - Users table
  - Cache tables
  - Jobs tables
  - Products table

---

## 🚀 How to Run the Application

### Prerequisites
- ✅ PHP 8.2+ (You have PHP 8.2.12)
- ✅ Composer (Installed)
- ✅ Node.js & npm (You have npm 11.1.0)

### Step 1: Install Dependencies (if not already done)
```powershell
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### Step 2: Build Frontend Assets
```powershell
# For development (with hot reload)
npm run dev

# OR for production
npm run build
```

### Step 3: Start the Development Server
```powershell
# In a new terminal window
php artisan serve
```

The application will be available at: **http://127.0.0.1:8000**

### Alternative: Run Everything Together
```powershell
composer run dev
```
This command runs the server, queue worker, logs, and Vite dev server together.

---

## 📋 Current Configuration

### Database
- **Type**: SQLite
- **Location**: `database/database.sqlite`
- **Status**: ✅ All tables created

### Environment Variables
- **APP_ENV**: local
- **APP_DEBUG**: true
- **APP_KEY**: ✅ Set
- **Database**: SQLite (configured)
- **Google OAuth**: ✅ Configured

### Storage
- **Public Storage Link**: ✅ Created
- **Location**: `storage/app/public` → `public/storage`

---

## 🔧 Common Errors and Solutions

### Error 1: "Unknown database 'antiga_db'"
**Cause**: Application trying to connect to MySQL database that doesn't exist.

**Solution**: 
- The `.env` file has been updated to use SQLite.
- If you see this error, run: `php artisan config:clear`

### Error 2: "SQLSTATE[HY000] General error: 1 no such table"
**Cause**: Migrations haven't been run.

**Solution**:
```powershell
php artisan migrate
```

### Error 3: "The stream or file could not be opened"
**Cause**: Storage directories don't have proper permissions.

**Solution**:
```powershell
# Ensure storage directories exist and are writable
php artisan storage:link
```

### Error 4: "Class 'Vite' not found" or assets not loading
**Cause**: Frontend assets haven't been built.

**Solution**:
```powershell
npm install
npm run dev
# OR for production
npm run build
```

### Error 5: "APP_KEY not set"
**Cause**: Application key is missing.

**Solution**:
```powershell
php artisan key:generate
```

### Error 6: "Route [login] not defined"
**Cause**: Routes cache is stale.

**Solution**:
```powershell
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

---

## 🔄 Switching Back to MySQL (Optional)

If you want to use MySQL instead of SQLite:

1. **Create the MySQL database**:
```sql
CREATE DATABASE antiga_db;
```

2. **Update `.env` file**:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=antiga_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

3. **Clear config and run migrations**:
```powershell
php artisan config:clear
php artisan migrate:fresh
```

---

## 📁 Project Structure

```
Antiga-laravel-app/
├── app/
│   ├── Http/Controllers/     # Application controllers
│   ├── Models/               # Eloquent models (User, Product)
│   └── ...
├── database/
│   ├── migrations/           # Database migrations
│   ├── seeders/              # Database seeders
│   └── database.sqlite       # SQLite database file
├── public/                   # Public web root
├── resources/
│   ├── views/                # Blade templates
│   ├── css/                  # Stylesheets
│   └── js/                   # JavaScript files
├── routes/
│   ├── web.php               # Web routes
│   └── auth.php              # Authentication routes
├── storage/                  # Application storage
└── .env                      # Environment configuration
```

---

## 🎯 Application Features

### Authentication
- ✅ User registration and login
- ✅ Google OAuth integration
- ✅ Password reset functionality
- ✅ Email verification

### Products Management
- ✅ Create products
- ✅ Update products
- ✅ Deactivate products
- ✅ Image uploads
- ✅ Category management

### Routes
- `/` - Welcome page
- `/login` - Login page
- `/register` - Registration page
- `/dashboard` - Dashboard (requires authentication)
- `/product` - Products listing
- `/products` - Product management (CRUD)

---

## 🧪 Testing the Application

1. **Start the server**:
```powershell
php artisan serve
```

2. **Visit the application**:
   - Open browser: http://127.0.0.1:8000
   - Register a new user or login
   - Access the dashboard

3. **Test database**:
```powershell
php artisan tinker
# Then in tinker:
>>> \App\Models\Product::count()
>>> \App\Models\User::count()
```

---

## 📝 Additional Commands

### Clear All Caches
```powershell
php artisan optimize:clear
```

### View Routes
```powershell
php artisan route:list
```

### Check Application Status
```powershell
php artisan about
```

### Run Database Seeders
```powershell
php artisan db:seed
```

### Create a New Migration
```powershell
php artisan make:migration create_table_name
```

---

## ⚠️ Important Notes

1. **Database File**: The SQLite database file (`database/database.sqlite`) should be included in your backups.

2. **Google OAuth**: The Google OAuth credentials are already configured in `.env`. Make sure the redirect URI matches:
   - `http://127.0.0.1:8000/auth/google/callback`

3. **File Uploads**: Product images are stored in `storage/app/public/products/` and are accessible via `public/storage/products/`.

4. **Environment**: The app is currently set to `APP_ENV=local` and `APP_DEBUG=true`. Change these for production.

---

## 🆘 Need Help?

If you encounter any issues:

1. Check the logs: `storage/logs/laravel.log`
2. Clear all caches: `php artisan optimize:clear`
3. Verify database connection: `php artisan migrate:status`
4. Check PHP version: `php -v` (should be 8.2+)
5. Verify Composer dependencies: `composer install`

---

## ✅ Setup Checklist

- [x] Database configured (SQLite)
- [x] All migrations run
- [x] Storage link created
- [x] APP_KEY set
- [x] Google OAuth configured
- [x] Dependencies installed
- [ ] Frontend assets built (run `npm run dev` or `npm run build`)
- [ ] Server started (run `php artisan serve`)

---

**Last Updated**: Database setup completed successfully. Application is ready to run!

