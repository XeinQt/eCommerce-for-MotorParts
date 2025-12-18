# AutoHubs Database Population Script
# This script will populate the database with admin, user, and products

Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "AutoHubs Database Population" -ForegroundColor Cyan
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host ""

# Check database connection first
Write-Host "Checking database connection..." -ForegroundColor Yellow
php artisan db:show

if ($LASTEXITCODE -ne 0) {
    Write-Host ""
    Write-Host "ERROR: Cannot connect to database!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please fix database connection first:" -ForegroundColor Yellow
    Write-Host "1. Check MySQL is running" -ForegroundColor White
    Write-Host "2. Verify .env file has correct credentials" -ForegroundColor White
    Write-Host "3. Or switch to SQLite (see FIX_DATABASE_CONNECTION.md)" -ForegroundColor White
    exit 1
}

Write-Host ""
Write-Host "Database connection OK!" -ForegroundColor Green
Write-Host ""

# Check if tables exist
Write-Host "Checking if migrations have been run..." -ForegroundColor Yellow
php artisan migrate:status

if ($LASTEXITCODE -ne 0) {
    Write-Host ""
    Write-Host "Running migrations first..." -ForegroundColor Yellow
    php artisan migrate:fresh
    
    if ($LASTEXITCODE -ne 0) {
        Write-Host "ERROR: Migrations failed!" -ForegroundColor Red
        exit 1
    }
}

Write-Host ""
Write-Host "Populating database with data..." -ForegroundColor Yellow
php artisan db:seed

if ($LASTEXITCODE -ne 0) {
    Write-Host "ERROR: Seeding failed!" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "Database Population Complete!" -ForegroundColor Green
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Created accounts:" -ForegroundColor Yellow
Write-Host "  Admin: email='admin', password='password'" -ForegroundColor White
Write-Host "  User:  email='iuser', password='password'" -ForegroundColor White
Write-Host ""
Write-Host "Created 12 automotive products!" -ForegroundColor Green
Write-Host ""

