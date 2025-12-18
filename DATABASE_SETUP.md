# AutoHubs Database Setup Guide

This guide will help you set up the database for AutoHubs with the required admin and user accounts.

## Prerequisites

- PHP 8.1 or higher
- Composer installed
- MySQL/MariaDB or SQLite
- Laravel dependencies installed (`composer install`)

## Database Configuration

### Option 1: MySQL/MariaDB (Recommended)

1. Create a `.env` file in the root directory (copy from `.env.example` if it doesn't exist)

2. Update the database configuration in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biol_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

3. Create the database manually (if needed):
```sql
CREATE DATABASE IF NOT EXISTS biol_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Option 2: SQLite (Default)

The system will use SQLite by default if MySQL is not configured. No additional setup needed.

## Setup Instructions

### Windows (PowerShell)

1. Open PowerShell in the project directory
2. Run the setup script:
```powershell
.\setup-database.ps1
```

### Linux/Mac (Bash)

1. Make the script executable:
```bash
chmod +x setup-database.sh
```

2. Run the setup script:
```bash
./setup-database.sh
```

### Manual Setup

If you prefer to set up manually:

1. **Create the database** (MySQL only):
```sql
CREATE DATABASE IF NOT EXISTS biol_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. **Run migrations**:
```bash
php artisan migrate:fresh
```

3. **Seed the database**:
```bash
php artisan db:seed
```

## Default Accounts

After running the setup, you will have the following accounts:

### Admin Account
- **Email:** `admin`
- **Password:** `password`
- **Role:** Admin
- **Access:** Full admin dashboard, product management, orders, reports

### User Account
- **Email:** `iuser`
- **Password:** `password`
- **Role:** User
- **Access:** User dashboard, shopping cart, wishlist, orders

## Seeded Data

The database will be populated with:
- 12 automotive products (engine oil, brake pads, LED headlights, etc.)
- All necessary database tables (users, products, carts, wishlists, orders, etc.)

## Troubleshooting

### Database Connection Error

If you encounter connection errors:
1. Verify your database credentials in `.env`
2. Ensure MySQL service is running (for MySQL)
3. Check database permissions

### Migration Errors

If migrations fail:
1. Ensure all dependencies are installed: `composer install`
2. Clear config cache: `php artisan config:clear`
3. Try running migrations individually

### Seeding Errors

If seeding fails:
1. Ensure migrations ran successfully
2. Check that the User model has the `role` field
3. Verify database connection

## Next Steps

After setup:
1. Start the development server: `php artisan serve`
2. Visit `http://localhost:8000`
3. Login with admin or user credentials
4. Start managing your AutoHubs store!

## Support

For issues or questions, check:
- Laravel documentation: https://laravel.com/docs
- Database migration guide: https://laravel.com/docs/migrations

