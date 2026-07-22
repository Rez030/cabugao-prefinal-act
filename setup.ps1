# Cabugao Hotel Booking System - Setup Script
# This script automates the setup process for the project

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Cabugao Hotel Booking System Setup" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check PHP version
Write-Host "[1/6] Checking PHP version..." -ForegroundColor Yellow
try {
    $phpVersion = php -r "echo PHP_VERSION;"
    Write-Host "PHP Version: $phpVersion" -ForegroundColor Green
    
    if ($phpVersion -notmatch "^8\.4") {
        Write-Host "ERROR: PHP 8.4 is required. Current version: $phpVersion" -ForegroundColor Red
        Write-Host ""
        Write-Host "Please install PHP 8.4 from: https://windows.php.net/download/" -ForegroundColor Yellow
        Write-Host "Extract to C:\php84 and add to PATH" -ForegroundColor Yellow
        Write-Host "Then restart VS Code and run this script again." -ForegroundColor Yellow
        Read-Host "Press Enter to exit"
        exit 1
    }
} catch {
    Write-Host "ERROR: PHP not found in PATH" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please install PHP 8.4 from: https://windows.php.net/download/" -ForegroundColor Yellow
    Write-Host "Extract to C:\php84 and add to PATH" -ForegroundColor Yellow
    Write-Host "Then restart VS Code and run this script again." -ForegroundColor Yellow
    Read-Host "Press Enter to exit"
    exit 1
}

# Check Composer
Write-Host "[2/6] Checking Composer..." -ForegroundColor Yellow
try {
    $composerVersion = composer --version
    Write-Host "Composer installed" -ForegroundColor Green
} catch {
    Write-Host "ERROR: Composer not found" -ForegroundColor Red
    Write-Host "Please install Composer from: https://getcomposer.org/download/" -ForegroundColor Yellow
    Read-Host "Press Enter to exit"
    exit 1
}

# Check Node.js
Write-Host "[3/6] Checking Node.js..." -ForegroundColor Yellow
try {
    $nodeVersion = node --version
    $npmVersion = npm --version
    Write-Host "Node.js: $nodeVersion" -ForegroundColor Green
    Write-Host "NPM: $npmVersion" -ForegroundColor Green
} catch {
    Write-Host "ERROR: Node.js not found" -ForegroundColor Red
    Write-Host "Please install Node.js from: https://nodejs.org/" -ForegroundColor Yellow
    Read-Host "Press Enter to exit"
    exit 1
}

# Check XAMPP MySQL
Write-Host "[4/6] Checking XAMPP MySQL..." -ForegroundColor Yellow
try {
    $mysqlTest = Test-NetConnection -ComputerName 127.0.0.1 -Port 3306 -WarningAction SilentlyContinue
    if ($mysqlTest.TcpTestSucceeded) {
        Write-Host "MySQL is running on port 3306" -ForegroundColor Green
    } else {
        Write-Host "WARNING: MySQL not accessible on port 3306" -ForegroundColor Yellow
        Write-Host "Please make sure XAMPP MySQL is running" -ForegroundColor Yellow
        $continue = Read-Host "Continue anyway? (y/n)"
        if ($continue -ne 'y') {
            exit 1
        }
    }
} catch {
    Write-Host "WARNING: Could not check MySQL status" -ForegroundColor Yellow
}

# Install Composer dependencies
Write-Host "[5/6] Installing Composer dependencies..." -ForegroundColor Yellow
Write-Host "This may take a few minutes..." -ForegroundColor Cyan
try {
    composer install
    Write-Host "Composer dependencies installed" -ForegroundColor Green
} catch {
    Write-Host "ERROR: Composer install failed" -ForegroundColor Red
    Write-Host "Try deleting composer.lock and running again" -ForegroundColor Yellow
    Read-Host "Press Enter to exit"
    exit 1
}

# Install NPM dependencies
Write-Host "Installing NPM dependencies..." -ForegroundColor Yellow
try {
    npm install
    Write-Host "NPM dependencies installed" -ForegroundColor Green
} catch {
    Write-Host "ERROR: NPM install failed" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}

# Generate application key
Write-Host "Generating application key..." -ForegroundColor Yellow
try {
    php artisan key:generate
    Write-Host "Application key generated" -ForegroundColor Green
} catch {
    Write-Host "ERROR: Key generation failed" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}

# Run migrations
Write-Host "Running database migrations..." -ForegroundColor Yellow
Write-Host "Make sure database 'cabugao_prefinal_act' exists in phpMyAdmin" -ForegroundColor Cyan
$continue = Read-Host "Continue with migrations? (y/n)"
if ($continue -eq 'y') {
    try {
        php artisan migrate
        Write-Host "Database migrations completed" -ForegroundColor Green
    } catch {
        Write-Host "ERROR: Migration failed" -ForegroundColor Red
        Write-Host "Make sure XAMPP MySQL is running and database exists" -ForegroundColor Yellow
        Read-Host "Press Enter to exit"
        exit 1
    }
} else {
    Write-Host "Skipping migrations. Run 'php artisan migrate' manually later." -ForegroundColor Yellow
}

# Build frontend assets
Write-Host "Building frontend assets..." -ForegroundColor Yellow
try {
    npm run build
    Write-Host "Frontend assets built" -ForegroundColor Green
} catch {
    Write-Host "ERROR: Build failed" -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}

# Setup complete
Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host "Setup Complete!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "To start the development server, run:" -ForegroundColor Cyan
Write-Host "php artisan serve" -ForegroundColor White
Write-Host ""
Write-Host "Then open your browser to:" -ForegroundColor Cyan
Write-Host "http://localhost:8000" -ForegroundColor White
Write-Host ""
Write-Host "For admin access, create a user and set is_admin=1 in database" -ForegroundColor Yellow
Write-Host ""
Read-Host "Press Enter to exit"
