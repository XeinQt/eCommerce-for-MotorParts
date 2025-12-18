#!/bin/bash

# AutoHubs Database Setup Script
# This script creates the database and runs migrations and seeders

echo "========================================="
echo "AutoHubs Database Setup"
echo "========================================="
echo ""

# Check if .env file exists
if [ ! -f .env ]; then
    echo "ERROR: .env file not found!"
    echo "Please create a .env file first by copying .env.example"
    exit 1
fi

# Read .env file to check database configuration
DB_CONNECTION=$(grep "^DB_CONNECTION=" .env | cut -d '=' -f2 | tr -d ' ')

# Check if database is MySQL
if [ "$DB_CONNECTION" = "mysql" ]; then
    echo "Detected MySQL database configuration"
    
    # Extract database name from .env
    DB_DATABASE=$(grep "^DB_DATABASE=" .env | cut -d '=' -f2 | tr -d ' ')
    DB_HOST=$(grep "^DB_HOST=" .env | cut -d '=' -f2 | tr -d ' ' || echo "127.0.0.1")
    DB_PORT=$(grep "^DB_PORT=" .env | cut -d '=' -f2 | tr -d ' ' || echo "3306")
    DB_USERNAME=$(grep "^DB_USERNAME=" .env | cut -d '=' -f2 | tr -d ' ' || echo "root")
    DB_PASSWORD=$(grep "^DB_PASSWORD=" .env | cut -d '=' -f2 | tr -d ' ' || echo "")
    
    echo "Database name: $DB_DATABASE"
    echo ""
    echo "Creating database '$DB_DATABASE'..."
    
    # Create database using MySQL command
    if [ -z "$DB_PASSWORD" ]; then
        mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USERNAME" -e "CREATE DATABASE IF NOT EXISTS $DB_DATABASE CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    else
        mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USERNAME" -p"$DB_PASSWORD" -e "CREATE DATABASE IF NOT EXISTS $DB_DATABASE CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    fi
    
    if [ $? -eq 0 ]; then
        echo "Database '$DB_DATABASE' created successfully!"
    else
        echo "Note: You may need to create the database manually if MySQL command is not available."
        echo "Run this SQL command in your MySQL client:"
        echo "CREATE DATABASE IF NOT EXISTS $DB_DATABASE CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    fi
else
    echo "Using SQLite database (default)"
fi

echo ""
echo "Running database migrations..."
php artisan migrate:fresh

if [ $? -ne 0 ]; then
    echo "ERROR: Migration failed!"
    exit 1
fi

echo ""
echo "Seeding database with admin and user accounts..."
php artisan db:seed

if [ $? -ne 0 ]; then
    echo "ERROR: Seeding failed!"
    exit 1
fi

echo ""
echo "========================================="
echo "Database Setup Complete!"
echo "========================================="
echo ""
echo "Admin Account:"
echo "  Email: admin"
echo "  Password: password"
echo ""
echo "User Account:"
echo "  Email: iuser"
echo "  Password: password"
echo ""
echo "All automotive products have been seeded!"
echo ""

