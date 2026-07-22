# InnKeep Hotel - Deployment Guide

## Free Deployment Platforms

### 1. **Render** (Recommended)
- **Free Tier:** Yes
- **Database:** PostgreSQL (free tier available)
- **SSL:** Automatic
- **Custom Domain:** Supported
- **Pros:** Easy setup, good documentation, automatic SSL
- **Cons:** Limited resources on free tier
- **URL:** https://render.com

### 2. **Railway**
- **Free Tier:** Yes (with credits)
- **Database:** PostgreSQL (free tier available)
- **SSL:** Automatic
- **Custom Domain:** Supported
- **Pros:** Modern interface, good performance
- **Cons:** Free tier has usage limits
- **URL:** https://railway.app

### 3. **Vercel**
- **Free Tier:** Yes
- **Database:** Requires external service
- **SSL:** Automatic
- **Custom Domain:** Supported
- **Pros:** Excellent performance, great for frontend
- **Cons:** Not optimized for Laravel backend
- **URL:** https://vercel.com

### 4. **Heroku** (No longer free)
- **Free Tier:** Discontinued as of November 2022
- **Not recommended** for free deployment

## Pre-Deployment Checklist

### 1. Environment Setup
- [ ] Copy `.env.example` to `.env`
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_URL` to your production domain
- [ ] Generate `APP_KEY` (run: `php artisan key:generate`)

### 2. Database Configuration
- [ ] Set database credentials in `.env`
- [ ] Run migrations: `php artisan migrate --force`
- [ ] Seed database if needed: `php artisan db:seed --force`

### 3. Email Configuration
- [ ] Set Gmail SMTP credentials
- [ ] Use app password (not regular password)
- [ ] Test email functionality

### 4. File Permissions
- [ ] Set `storage/` directory permissions: `chmod -R 775 storage`
- [ ] Set `bootstrap/cache/` permissions: `chmod -R 775 bootstrap/cache`

### 5. Optimization
- [ ] Cache config: `php artisan config:cache`
- [ ] Cache routes: `php artisan route:cache`
- [ ] Cache views: `php artisan view:cache`
- [ ] Optimize autoloader: `composer install --optimize-autoloader --no-dev`

## Deployment Steps (Render)

### 1. Prepare Your Code
```bash
# Commit all changes
git add .
git commit -m "Ready for deployment"
git push origin main
```

### 2. Create Render Account
- Sign up at https://render.com
- Connect your GitHub repository

### 3. Create Web Service
- Click "New" → "Web Service"
- Select your repository
- Configure:
  - **Build Command:** `composer install --optimize-autoloader --no-dev && php artisan key:generate && php artisan migrate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache`
  - **Start Command:** `php artisan serve --host=0.0.0.0 --port=$PORT`
  - **Runtime:** PHP 8.2 or higher

### 4. Create PostgreSQL Database
- Click "New" → "PostgreSQL"
- Copy database credentials to `.env` in Render dashboard

### 5. Environment Variables
Add these in Render dashboard:
```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-app.onrender.com
DB_HOST=your-db-host
DB_PORT=5432
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="InnKeep Hotel"
```

### 6. Deploy
- Click "Deploy Web Service"
- Wait for deployment to complete
- Access your app at the provided URL

## Post-Deployment

### 1. Test Critical Functions
- [ ] User registration and login
- [ ] OTP email delivery
- [ ] Booking creation
- [ ] Admin panel access
- [ ] Image uploads

### 2. Monitor Logs
- Check Render logs for errors
- Monitor email delivery
- Check database performance

### 3. Backup Strategy
- Enable automated backups (Render provides this)
- Export database regularly
- Keep local backup of images

## Troubleshooting

### Common Issues

**1. 500 Internal Server Error**
- Check logs in Render dashboard
- Verify `.env` variables are set correctly
- Ensure database migrations ran successfully

**2. Email Not Sending**
- Verify Gmail app password is correct
- Check SMTP settings in `.env`
- Ensure `MAIL_ENCRYPTION=tls`

**3. Images Not Loading**
- Run `php artisan storage:link` if needed
- Check file permissions on `storage/` directory
- Verify `APP_URL` is set correctly

**4. Database Connection Failed**
- Verify database credentials
- Check if database is running
- Ensure database allows remote connections

## Security Recommendations

1. **Environment Variables:** Never commit `.env` file
2. **HTTPS:** Always use HTTPS in production
3. **Database:** Use strong passwords and limit access
4. **Email:** Use app passwords, not regular passwords
5. **Updates:** Keep Laravel and dependencies updated
6. **Backups:** Regular database backups

## Custom Domain (Optional)

1. Purchase domain from registrar
2. Add custom domain in Render dashboard
3. Update DNS records (CNAME)
4. Wait for SSL certificate to be issued
5. Update `APP_URL` in environment variables

## Support

- Render Documentation: https://render.com/docs
- Laravel Deployment: https://laravel.com/docs/deployment
- Gmail App Passwords: https://support.google.com/accounts/answer/185833
