# AutoHubs Database Setup Script
# This script creates the database and runs migrations and seeders

Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "AutoHubs Database Setup" -ForegroundColor Cyan
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host ""

# Check if .env file exists
if (-not (Test-Path ".env")) {
    Write-Host "ERROR: .env file not found!" -ForegroundColor Red
    Write-Host "Please create a .env file first by copying .env.example" -ForegroundColor Yellow
    exit 1
}

# Read .env file to check database configuration
$envContent = Get-Content ".env" -Raw

# Check if database is MySQL
if ($envContent -match "DB_CONNECTION=mysql") {
    Write-Host "Detected MySQL database configuration" -ForegroundColor Green
    
        # Extract database name from .env (default to biol_db)
        if ($envContent -match "DB_DATABASE=([^\r\n]+)") {
            $dbName = $matches[1].Trim()
        } else {
            $dbName = "biol_db"
            Write-Host "Database name not found in .env, using default: $dbName" -ForegroundColor Yellow
        }
        Write-Host "Database name: $dbName" -ForegroundColor Yellow
        
        # Extract MySQL credentials
        $dbHost = "127.0.0.1"
        $dbPort = "3306"
        $dbUser = "root"
        $dbPass = ""
        
        if ($envContent -match "DB_HOST=([^\r\n]+)") {
            $dbHost = $matches[1].Trim()
        }
        if ($envContent -match "DB_PORT=([^\r\n]+)") {
            $dbPort = $matches[1].Trim()
        }
        if ($envContent -match "DB_USERNAME=([^\r\n]+)") {
            $dbUser = $matches[1].Trim()
        }
        if ($envContent -match "DB_PASSWORD=([^\r\n]+)") {
            $dbPass = $matches[1].Trim()
        }
        
        Write-Host ""
        Write-Host "Creating database '$dbName'..." -ForegroundColor Yellow
        
        # Create database using MySQL command
        $createDbCommand = "mysql -h $dbHost -P $dbPort -u $dbUser"
        if ($dbPass) {
            $createDbCommand += " -p$dbPass"
        }
        $createDbCommand += " -e `"CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`""
        
        try {
            Invoke-Expression $createDbCommand
            Write-Host "Database '$dbName' created successfully!" -ForegroundColor Green
        } catch {
            Write-Host "Note: You may need to create the database manually if MySQL command is not available." -ForegroundColor Yellow
            Write-Host "Run this SQL command in your MySQL client:" -ForegroundColor Yellow
            Write-Host "CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" -ForegroundColor Cyan
        }
    }
} else {
    Write-Host "Using SQLite database (default)" -ForegroundColor Green
}

Write-Host ""
Write-Host "Running database migrations..." -ForegroundColor Yellow
php artisan migrate:fresh

if ($LASTEXITCODE -ne 0) {
    Write-Host "ERROR: Migration failed!" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Seeding database with admin and user accounts..." -ForegroundColor Yellow
php artisan db:seed

if ($LASTEXITCODE -ne 0) {
    Write-Host "ERROR: Seeding failed!" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "Database Setup Complete!" -ForegroundColor Green
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Admin Account:" -ForegroundColor Yellow
Write-Host "  Email: admin" -ForegroundColor White
Write-Host "  Password: password" -ForegroundColor White
Write-Host ""
Write-Host "User Account:" -ForegroundColor Yellow
Write-Host "  Email: iuser" -ForegroundColor White
Write-Host "  Password: password" -ForegroundColor White
Write-Host ""
Write-Host "All automotive products have been seeded!" -ForegroundColor Green
Write-Host ""
