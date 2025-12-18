# XAMPP MySQL Setup Script for AutoHubs

Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "XAMPP MySQL Setup for AutoHubs" -ForegroundColor Cyan
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host ""

# Check if XAMPP MySQL is running
Write-Host "Checking if XAMPP MySQL is running..." -ForegroundColor Yellow

$mysqlProcess = Get-Process -Name "mysqld" -ErrorAction SilentlyContinue
if (-not $mysqlProcess) {
    Write-Host "WARNING: MySQL process not found!" -ForegroundColor Red
    Write-Host "Please start MySQL from XAMPP Control Panel first!" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Steps:" -ForegroundColor Cyan
    Write-Host "1. Open XAMPP Control Panel" -ForegroundColor White
    Write-Host "2. Click 'Start' next to MySQL" -ForegroundColor White
    Write-Host "3. Wait until it shows 'Running'" -ForegroundColor White
    Write-Host "4. Run this script again" -ForegroundColor White
    exit 1
}

Write-Host "MySQL is running!" -ForegroundColor Green
Write-Host ""

# Check if XAMPP MySQL path exists
$xamppPath = "C:\xampp\mysql\bin\mysql.exe"
if (-not (Test-Path $xamppPath)) {
    Write-Host "XAMPP MySQL not found at: $xamppPath" -ForegroundColor Yellow
    Write-Host "Please update the path in this script or create database manually" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "You can create database using phpMyAdmin:" -ForegroundColor Cyan
    Write-Host "1. Go to: http://localhost/phpmyadmin" -ForegroundColor White
    Write-Host "2. Click 'New' and create database: biol_db" -ForegroundColor White
    Write-Host "3. Collation: utf8mb4_unicode_ci" -ForegroundColor White
    Write-Host ""
} else {
    Write-Host "Creating database 'biol_db'..." -ForegroundColor Yellow
    
    # Try to create database (XAMPP root usually has no password)
    $createDbScript = @"
CREATE DATABASE IF NOT EXISTS biol_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
"@
    
    $createDbScript | & $xamppPath -u root 2>&1 | Out-Null
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "Database 'biol_db' created successfully!" -ForegroundColor Green
    } else {
        Write-Host "Note: Database creation may have failed. Create it manually in phpMyAdmin." -ForegroundColor Yellow
        Write-Host "Or database might already exist (that's OK)." -ForegroundColor Yellow
    }
}

Write-Host ""
Write-Host "Checking .env configuration..." -ForegroundColor Yellow

# Check if .env exists
if (-not (Test-Path ".env")) {
    Write-Host "ERROR: .env file not found!" -ForegroundColor Red
    Write-Host "Please create .env file first!" -ForegroundColor Yellow
    exit 1
}

# Check .env configuration
$envContent = Get-Content ".env" -Raw

if ($envContent -notmatch "DB_CONNECTION=mysql") {
    Write-Host "WARNING: DB_CONNECTION is not set to 'mysql'" -ForegroundColor Yellow
    Write-Host "Please update .env file:" -ForegroundColor Yellow
    Write-Host "DB_CONNECTION=mysql" -ForegroundColor Cyan
    Write-Host "DB_HOST=127.0.0.1" -ForegroundColor Cyan
    Write-Host "DB_PORT=3306" -ForegroundColor Cyan
    Write-Host "DB_DATABASE=biol_db" -ForegroundColor Cyan
    Write-Host "DB_USERNAME=root" -ForegroundColor Cyan
    Write-Host "DB_PASSWORD=" -ForegroundColor Cyan
    Write-Host ""
}

Write-Host ""
Write-Host "Clearing config cache..." -ForegroundColor Yellow
php artisan config:clear

Write-Host ""
Write-Host "Running migrations and seeding database..." -ForegroundColor Yellow
Write-Host "This will create all tables and populate with:" -ForegroundColor Cyan
Write-Host "  - Admin account (email: admin, password: password)" -ForegroundColor White
Write-Host "  - User account (email: iuser, password: password)" -ForegroundColor White
Write-Host "  - 12 automotive products" -ForegroundColor White
Write-Host ""

php artisan migrate:fresh --seed

if ($LASTEXITCODE -eq 0) {
    Write-Host ""
    Write-Host "=========================================" -ForegroundColor Cyan
    Write-Host "Setup Complete!" -ForegroundColor Green
    Write-Host "=========================================" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Database 'biol_db' is now populated with:" -ForegroundColor Green
    Write-Host "  ✓ Admin account" -ForegroundColor White
    Write-Host "  ✓ User account" -ForegroundColor White
    Write-Host "  ✓ 12 automotive products" -ForegroundColor White
    Write-Host ""
    Write-Host "You can verify in phpMyAdmin: http://localhost/phpmyadmin" -ForegroundColor Cyan
    Write-Host ""
} else {
    Write-Host ""
    Write-Host "ERROR: Migration/Seeding failed!" -ForegroundColor Red
    Write-Host "Please check:" -ForegroundColor Yellow
    Write-Host "1. MySQL is running in XAMPP" -ForegroundColor White
    Write-Host "2. Database 'biol_db' exists" -ForegroundColor White
    Write-Host "3. .env file has correct MySQL credentials" -ForegroundColor White
    Write-Host "4. MySQL root password (usually empty for XAMPP)" -ForegroundColor White
    Write-Host ""
}


