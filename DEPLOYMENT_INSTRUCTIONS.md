# PalolaShop Deployment Instructions

## Option 1: Deploy to Railway (Recommended for beginners)

### Prerequisites
1. Create a free account at [railway.app](https://railway.app)
2. Install Railway CLI: `npm install -g @railway/cli` or follow [installation guide](https://docs.railway.app/guides/cli)

### Steps

1. **Prepare your code:**
   ```bash
   # Navigate to your project directory
   cd /Applications/XAMPP/xamppfiles/htdocs/project\ laravel/palola_shop
   
   # Initialize git repository (if not already done)
   git init
   git add .
   git commit -m "Initial commit for deployment"
   ```

2. **Deploy to Railway:**
   ```bash
   # Login to Railway
   railway login
   
   # Create a new project
   railway init
   
   # Deploy your application
   railway up
   ```

3. **Set up database:**
   - In Railway dashboard, add a MySQL database to your project
   - Railway will automatically provide database environment variables

4. **Configure environment variables:**
   In Railway dashboard, go to your project settings and add these variables:
   ```
   APP_KEY=base64:yours_generated_key_here
   MAIL_USERNAME=your_gmail_address@gmail.com
   MAIL_PASSWORD=your_app_password
   MAIL_FROM_ADDRESS=your_gmail_address@gmail.com
   PAYPAL_CLIENT_ID=your_paypal_client_id
   PAYPAL_CLIENT_SECRET=your_paypal_secret
   ```

5. **Generate APP_KEY:**
   ```bash
   # Run this locally to generate a key
   php artisan key:generate --show
   
   # Copy the generated key and add it as APP_KEY in Railway environment variables
   ```

6. **Run migrations:**
   ```bash
   # Connect to your Railway project
   railway shell
   
   # Run migrations
   php artisan migrate --force
   ```

7. **Create admin user:**
   ```bash
   # While in Railway shell, run:
   php artisan db:seed --class=AdminUserSeeder
   ```

## Option 2: Deploy to Render

### Steps

1. **Create render.yaml file:**
   ```yaml
   services:
     - type: web
       name: palolashop
       env: php
       buildCommand: "./build.sh"
       startCommand: "php artisan serve --host=0.0.0.0 --port=$PORT"
       envVars:
         - key: APP_KEY
           sync: false
         - key: DB_HOST
           sync: false
         - key: DB_PORT
           sync: false
         - key: DB_DATABASE
           sync: false
         - key: DB_USERNAME
           sync: false
         - key: DB_PASSWORD
           sync: false
   ```

2. **Create build.sh file:**
   ```bash
   #!/usr/bin/env bash
   # Install PHP dependencies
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
   
   # Run migrations
   php artisan migrate --force
   ```

3. **Push to GitHub and connect to Render**

## Post-Deployment Steps

1. **Access your application:**
   After deployment, you'll get a URL like `https://your-app-name.up.railway.app`

2. **Admin Login:**
   - Email: admin@example.com
   - Password: password
   - Change these credentials after first login

3. **Update PayPal credentials:**
   - Get production credentials from PayPal Developer Dashboard
   - Update PAYPAL_CLIENT_ID and PAYPAL_CLIENT_SECRET in environment variables

## Troubleshooting

1. **Application not starting:**
   - Check logs in Railway/Render dashboard
   - Ensure all required environment variables are set

2. **Database connection issues:**
   - Verify database credentials in environment variables
   - Check if database service is running

3. **Missing CSS/assets:**
   - Ensure `npm run build` was executed during deployment
   - Check if public/build directory was generated

## Required Documentation Submission

For your assignment, you'll need to provide:

1. **Live URL:** The URL provided by Railway/Render after deployment
2. **Admin credentials:** 
   - Email: admin@example.com
   - Password: password (change after first login)
3. **GitHub repository link:** Your repository URL
4. **Setup documentation:** This file (DEPLOYMENT_INSTRUCTIONS.md)