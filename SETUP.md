# Setup Guide - Cabugao Hotel Booking System

This guide will help you set up the project on any Windows PC/laptop with PHP 8.4 and XAMPP.

## Prerequisites

### 1. Install PHP 8.4

**Option A: Download PHP 8.4 (Recommended for portability)**

1. Download PHP 8.4 for Windows from: https://windows.php.net/download/
2. Choose the **Non-Thread Safe (NTS)** x64 version
3. Extract to: `C:\php84`
4. Add PHP to your PATH:
   - Press `Win + X` and select "System"
   - Click "Advanced system settings"
   - Click "Environment Variables"
   - Under "System variables", find "Path" and click "Edit"
   - Click "New" and add: `C:\php84`
   - Click OK on all dialogs
5. Restart VS Code and any open terminals
6. Verify installation:
   ```bash
   php --version
   ```
   Should show: `PHP 8.4.x`

**Option B: Use XAMPP with PHP 8.4**

1. Download XAMPP with PHP 8.4 from: https://www.apachefriends.org/
2. Install XAMPP to default location: `C:\xampp`
3. Add XAMPP PHP to PATH (same steps as above, use: `C:\xampp\php`)
4. Restart VS Code and terminals

### 2. Install Composer

1. Download Composer from: https://getcomposer.org/download/
2. Run the installer
3. Choose PHP 8.4 when prompted
4. Verify installation:
   ```bash
   composer --version
   ```

### 3. Install Node.js (for Vite)

1. Download Node.js LTS from: https://nodejs.org/
2. Install with default settings
3. Verify installation:
   ```bash
   node --version
   npm --version
   ```

### 4. Install Git (Optional but recommended)

1. Download Git from: https://git-scm.com/download/win
2. Install with default settings

## Database Setup (XAMPP)

### 1. Start XAMPP Services

1. Open XAMPP Control Panel
2. Start **Apache** and **MySQL**
3. Make sure both show as green (running)

### 2. Create Database

1. Open browser and go to: http://localhost/phpmyadmin
2. Click "New" in the left sidebar
3. Enter database name: `cabugao_prefinal_act`
4. Click "Create"

### 3. Configure .env File

The project already has `.env.example` configured for XAMPP:
- Database: `cabugao_prefinal_act`
- Host: `127.0.0.1`
- Port: `3306`
- Username: `root`
- Password: (empty - XAMPP default)

If your `.env` file doesn't exist, copy from example:
```bash
copy .env.example .env
```

## Project Setup

### 1. Install Dependencies

Open terminal in project folder and run:
```bash
composer install
npm install
```

### 2. Generate Application Key

```bash
php artisan key:generate
```

### 3. Run Migrations

```bash
php artisan migrate
```

### 4. Build Frontend Assets

```bash
npm run build
```

### 5. Start Development Server

```bash
php artisan serve
```

### 6. Access the Application

Open your browser and go to:
- Main site: http://localhost:8000
- Admin panel: http://localhost:8000/admin (after logging in as admin)

## Quick Start Script (Windows)

Run this PowerShell script to automate setup:

```powershell
# setup.ps1
Write-Host "Starting Cabugao Hotel Booking System Setup..." -ForegroundColor Green

# Check PHP version
$phpVersion = php -r "echo PHP_VERSION;"
Write-Host "PHP Version: $phpVersion" -ForegroundColor Cyan

if ($phpVersion -notmatch "^8\.4") {
    Write-Host "ERROR: PHP 8.4 is required. Current version: $phpVersion" -ForegroundColor Red
    exit 1
}

# Install dependencies
Write-Host "Installing Composer dependencies..." -ForegroundColor Cyan
composer install

Write-Host "Installing NPM dependencies..." -ForegroundColor Cyan
npm install

# Generate key
Write-Host "Generating application key..." -ForegroundColor Cyan
php artisan key:generate

# Run migrations
Write-Host "Running database migrations..." -ForegroundColor Cyan
php artisan migrate

# Build assets
Write-Host "Building frontend assets..." -ForegroundColor Cyan
npm run build

Write-Host "Setup complete! Run 'php artisan serve' to start the server." -ForegroundColor Green
```

Save as `setup.ps1` and run:
```powershell
.\setup.ps1
```

## Troubleshooting

### PHP not found after installation
- Restart VS Code completely
- Restart your terminal
- Run `refreshenv` in PowerShell (if using PowerShell Community Extensions)

### Composer install fails
- Delete `composer.lock` file
- Run `composer install` again

### Database connection error
- Make sure XAMPP MySQL is running
- Check `.env` database settings match your XAMPP config
- Verify database exists in phpMyAdmin

### Port 8000 already in use
- Run with custom port: `php artisan serve --port=8080`

### Migration errors
- Drop the database in phpMyAdmin and recreate it
- Run `php artisan migrate:fresh` to reset

## Default Admin Account

After setup, create an admin account:
1. Register a new user at http://localhost:8000/register
2. Manually set `is_admin = 1` in the `users` table via phpMyAdmin
3. Login with that account to access admin panel

## Project Structure

```
cabugao-prefinal-act/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── BookingController.php
│   │   │   ├── AdminController.php
│   │   │   └── ...
│   │   └── ...
│   └── Models/
├── resources/
│   └── views/
│       ├── admin/
│       ├── bookings/
│       └── ...
├── routes/
│   └── web.php
├── .env
├── composer.json
└── package.json
```

## Features

- **Guest Booking Wizard**: 4-step booking process with calendar
- **Admin Panel**: Dashboard, bookings management, room management
- **Booking Approval**: Admin can approve/reject pending bookings
- **PDF Receipts**: Generate booking receipts as PDF
- **Light Theme**: Modern, clean UI design

## Support

For issues or questions, refer to the Laravel documentation: https://laravel.com/docs
