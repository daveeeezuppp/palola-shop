# PalolaShop Deployment Guide

This guide will help you deploy the PalolaShop Laravel application to a live hosting environment.

## Prerequisites

1. A hosting account with:
   - PHP 8.2 or higher
   - MySQL 5.7 or higher
   - Composer
   - Node.js and npm
   - SSH access (recommended)

2. A domain name pointing to your hosting account

3. Database credentials

## Deployment Steps

### 1. Prepare Your Local Environment

Before deploying, make sure your application is ready for production:

```bash
# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Install Node dependencies
npm install

# Build frontend assets
npm run build

# Generate application key
php artisan key:generate

# Cache configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

### 2. Upload Files to Server

You can upload files using:
- Git (if your hosting supports it)
- FTP/SFTP
- SCP/Rsync

Important directories to upload:
```
app/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
vendor/
.env (configured for production)
artisan
composer.json
package.json
vite.config.js
```

Directories NOT to upload:
```
node_modules/ (install on server instead)
.git/ (unless needed)
```

### 3. Configure Production Environment

1. Copy `.env.production` to `.env` on your server
2. Update the following values in `.env`:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com
   
   DB_HOST=your_database_host
   DB_DATABASE=your_database_name
   DB_USERNAME=your_database_username
   DB_PASSWORD=your_database_password
   
   PAYPAL_MODE=live
   PAYPAL_CLIENT_ID=your_production_client_id
   PAYPAL_CLIENT_SECRET=your_production_client_secret
   ```

### 4. Set File Permissions

Run these commands on your server:
```bash
# Set permissions for storage and cache
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# If using SQLite database
chmod 664 database/database.sqlite
```

### 5. Run Database Migrations

```bash
php artisan migrate --force
```

### 6. Configure Web Server

#### For Apache:
Ensure mod_rewrite is enabled and your `.htaccess` file is in place in the `public/` directory.

#### For Nginx:
Configure your server block:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/your/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 7. Set Up Cron Jobs

Add this cron job for Laravel's scheduler:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### 8. Using the Deployment Script

You can also use the provided deployment script:
```bash
./deploy.sh
```

## Recommended Hosting Providers

1. **DigitalOcean** - Great for VPS with Laravel Forge integration
2. **AWS EC2** - Scalable cloud solution
3. **Heroku** - Platform-as-a-Service (PaaS) - easy deployment
4. **Laravel Forge** - Server management tool that works with various providers
5. **Vultr** - Similar to DigitalOcean with good performance

## Troubleshooting

1. **500 Internal Server Error**:
   - Check file permissions
   - Verify `.env` configuration
   - Check Laravel logs in `storage/logs/`

2. **404 Errors for Routes**:
   - Ensure mod_rewrite is enabled (Apache)
   - Check web server configuration

3. **Database Connection Issues**:
   - Verify database credentials in `.env`
   - Ensure database server is accessible

4. **Asset Loading Issues**:
   - Run `npm run build` on the server
   - Check file permissions on `public/` directory

## Security Recommendations

1. Set proper file permissions
2. Use HTTPS with SSL certificate
3. Regularly update dependencies
4. Set strong passwords
5. Disable debug mode in production
6. Regular backups of database and files

## Support

For additional help, refer to the official Laravel documentation or contact your hosting provider's support team.