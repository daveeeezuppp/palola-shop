# PalolaShop Deployment Checklist

## Pre-deployment Tasks

- [ ] Update `.env.production` with correct production values
- [ ] Generate new APP_KEY for production
- [ ] Update PayPal credentials for production mode
- [ ] Review all configuration files for production settings
- [ ] Run tests locally to ensure application is working
- [ ] Commit all changes to version control

## Server Requirements

- [ ] PHP 8.2 or higher
- [ ] MySQL 5.7 or higher
- [ ] Composer installed
- [ ] Node.js and npm installed
- [ ] Git (optional but recommended)
- [ ] SSH access to server

## Deployment Steps

### 1. Upload Files
- [ ] Upload application files to server
- [ ] Exclude `node_modules/`, `.git/`, and local `.env` file
- [ ] Ensure proper directory structure

### 2. Install Dependencies
- [ ] Run `composer install --optimize-autoloader --no-dev`
- [ ] Run `npm install`
- [ ] Run `npm run build`

### 3. Configure Environment
- [ ] Copy `.env.production` to `.env`
- [ ] Update database credentials
- [ ] Update PayPal production credentials
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`

### 4. Generate Keys and Cache
- [ ] Run `php artisan key:generate --force`
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Run `php artisan event:cache`

### 5. Database Setup
- [ ] Create database
- [ ] Run `php artisan migrate --force`
- [ ] Seed database if needed (optional)

### 6. Set Permissions
- [ ] Run `chmod -R 755 storage bootstrap/cache`
- [ ] Run `chown -R www-data:www-data storage bootstrap/cache`

### 7. Configure Web Server
- [ ] Set document root to `public/` directory
- [ ] Configure virtual host
- [ ] Enable SSL/HTTPS (recommended)

### 8. Set Up Cron Jobs
- [ ] Add Laravel scheduler cron job:
      `* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1`

### 9. Final Verification
- [ ] Visit `/health` endpoint to verify deployment
- [ ] Test all major functionality
- [ ] Verify email sending works
- [ ] Verify payment processing works
- [ ] Check error logs for any issues

## Post-deployment Tasks

- [ ] Update DNS records if changing domains
- [ ] Set up monitoring and alerts
- [ ] Configure backups
- [ ] Test recovery procedures
- [ ] Document deployment process
- [ ] Notify stakeholders of successful deployment

## Troubleshooting

### Common Issues
1. **500 Internal Server Error**
   - Check file permissions
   - Verify `.env` configuration
   - Check Laravel logs in `storage/logs/`

2. **404 Errors for Routes**
   - Ensure mod_rewrite is enabled (Apache)
   - Check web server configuration

3. **Database Connection Issues**
   - Verify database credentials in `.env`
   - Ensure database server is accessible

4. **Asset Loading Issues**
   - Run `npm run build` on the server
   - Check file permissions on `public/` directory

### Emergency Rollback
- [ ] Restore previous version from backup
- [ ] Restore database from backup
- [ ] Revert DNS changes if applicable
- [ ] Notify team and users