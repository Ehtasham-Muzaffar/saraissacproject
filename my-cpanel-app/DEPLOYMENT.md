# cPanel Deployment Guide for Laravel 11 (Vite + Tailwind)

This guide provides step-by-step instructions for deploying your Laravel application to a shared hosting environment using cPanel.

## Prerequisites
Before uploading files to cPanel, you must prepare the application locally.

### 1. Compile Assets Locally
Shared hosting usually doesn't have the resources (or correct Node.js versions) to compile Vite assets. You must build them locally first.
Run the following command in your local terminal:
```bash
npm run build
```
This will generate the `public/build` directory containing your compiled CSS and JS.

### 2. Optimize Laravel for Production
Run these commands locally to ensure everything is cached and ready:
```bash
php artisan optimize
php artisan view:cache
php artisan event:cache
```

## Folder Structure for cPanel
To ensure maximum security, **do not** place your core Laravel files inside the `public_html` folder. Instead, we will keep the core files one level above, and only put the contents of the `public` folder inside `public_html`.

### Desired Structure:
```text
/home/your_cpanel_username/
  ├── laravel_core/         <-- All Laravel files EXCEPT the public directory go here
  ├── public_html/          <-- The CONTENTS of the public directory go here
```

## Deployment Steps

### Step 1: Zip the Files
1. Create a zip of your entire Laravel project folder (excluding `node_modules` and `.git`).
2. Upload this zip file to your cPanel File Manager into the root directory (`/home/your_username/`), **NOT** inside `public_html`.

### Step 2: Extract and Organize
1. Extract the zip file. Let's assume you renamed the extracted folder to `laravel_core`.
2. Open the `laravel_core/public` directory.
3. Select ALL files and folders inside `public` (including `index.php`, `.htaccess`, and the `build` folder).
4. **Move** them to the `public_html` directory.

### Step 3: Update `index.php` Paths
Since we moved the `index.php` file, we must update the paths so it knows where the `laravel_core` folder is.
Open `public_html/index.php` in the cPanel code editor.

Find these lines:
```php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
```

Change them to point to the `laravel_core` folder:
```php
require __DIR__.'/../laravel_core/vendor/autoload.php';
$app = require_once __DIR__.'/../laravel_core/bootstrap/app.php';
```

### Step 4: Configure Database in cPanel
1. Open **MySQL® Databases** in cPanel.
2. Create a new Database (e.g., `user_ecommerce`).
3. Create a new MySQL User and generate a strong password.
4. Add the User to the Database and grant **ALL PRIVILEGES**.

### Step 5: Update `.env` File
Open `/home/your_username/laravel_core/.env` in the cPanel editor and update:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_cpanel_db_name
DB_USERNAME=your_cpanel_db_user
DB_PASSWORD=your_strong_password
```

### Step 6: Symlink for Storage (Images)
If you are using Spatie MediaLibrary or storing images in `storage/app/public`, you need to link it.
Since you can't always run `php artisan storage:link` on shared hosting, create a route temporarily in `routes/web.php`:

```php
Route::get('/linkstorage', function () {
    $targetFolder = $_SERVER['DOCUMENT_ROOT'].'/../laravel_core/storage/app/public';
    $linkFolder = $_SERVER['DOCUMENT_ROOT'].'/storage';
    symlink($targetFolder, $linkFolder);
    echo 'Symlink process successfully completed';
});
```
Visit `yourdomain.com/linkstorage` once to create the link, then remove the route.

### Step 7: Run Migrations
If you don't have SSH access to run `php artisan migrate`, you have two options:
1. Export your local MySQL database using phpMyAdmin and Import it into your cPanel phpMyAdmin.
2. Use a temporary route in `web.php` to run migrations:
```php
Route::get('/run-migrations', function () {
    Artisan::call('migrate', ['--force' => true]);
    return 'Migrations ran successfully';
});
```

Your Laravel 11 application is now fully deployed and secure on cPanel!
