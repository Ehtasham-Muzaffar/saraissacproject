# Complete Step-by-Step cPanel Deployment Guide
**Project:** Sara & Issac Luxury Pret & Handcrafted Jewelry  
**Framework:** Laravel 11 + Livewire 3 + Tailwind CSS + Vite

---

## Architecture Overview (Recommended & Secure)
On cPanel shared hosting, never dump your `.env` or `vendor` folders directly inside `public_html`. Instead, follow the standard industry separation:

```text
/home/your_cpanel_username/
├── saraissac_core/          <-- Core Laravel files (app, config, routes, database, storage, vendor, .env)
└── public_html/             <-- ONLY public assets (index.php, .htaccess, build/, images/, favicon, storage link)
```

---

## Phase 1: Local Preparation (Already Done)

### 1. Compile Frontend Assets
Assets have already been compiled for production:
```bash
npm run build
```
*(Generates the `public/build/` directory with optimized CSS and JavaScript)*

### 2. Create the Upload Package
From your local project terminal in `/home/shami/Desktop/saraissacsite/my-cpanel-app`:
```bash
zip -r ../saraissac_cpanel.zip . -x "node_modules/*" ".git/*" "tests/*"
```
This produces `saraissac_cpanel.zip` ready to upload.

---

## Phase 2: cPanel Setup (Step-by-Step)

### Step 1: Set PHP Version to 8.2 or 8.3
1. Log in to your **cPanel**.
2. Search for **"Select PHP Version"** or **"MultiPHP Manager"**.
3. Set your domain to **PHP 8.2** or **PHP 8.3**.
4. In **PHP Extensions**, ensure the following are enabled:
   - `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `json`, `mbstring`, `openssl`, `pcre`, `pdo_mysql`, `tokenizer`, `xml`, `gd` (or `imagick`).

---

### Step 2: Create MySQL Database & User
1. In cPanel, open **"MySQL® Databases"** (or **"MySQL Database Wizard"**).
2. **Create New Database**: e.g., `youruser_saraissac`.
3. **Create New User**: e.g., `youruser_dbuser` with a strong password.
4. **Add User to Database**:
   - Check **"ALL PRIVILEGES"**.
   - Click **Make Changes**.
5. Note down:
   - Database Name: `youruser_saraissac`
   - Database Username: `youruser_dbuser`
   - Password: `your_password`

---

### Step 3: Upload and Organize Files
1. In cPanel, open **File Manager**.
2. Navigate to your user home root directory: `/home/your_cpanel_username/` (one level **above** `public_html`).
3. Click **Upload** and upload `saraissac_cpanel.zip`.
4. Right-click `saraissac_cpanel.zip` and select **Extract**.
5. Rename the extracted folder to `saraissac_core`.
6. Open `saraissac_core/public/`:
   - Click **Select All** (to select `index.php`, `.htaccess`, `build/`, `images/`, `favicon.*`, `robots.txt`).
   - Click **Move** in the top toolbar.
   - Set destination to: `/public_html/`.
   - Click **Move Files**.

---

### Step 4: Link `public_html/index.php` to Core
1. In **File Manager**, go to `/public_html/`.
2. Right-click **`index.php`** and select **Edit**.
3. Find lines 45-55:
   ```php
   require __DIR__.'/../vendor/autoload.php';
   $app = require_once __DIR__.'/../bootstrap/app.php';
   ```
4. Change them to point into `saraissac_core`:
   ```php
   require __DIR__.'/../saraissac_core/vendor/autoload.php';
   $app = require_once __DIR__.'/../saraissac_core/bootstrap/app.php';
   ```
5. Click **Save Changes**.

---

### Step 5: Configure `.env` on Server
1. In **File Manager**, go to `/home/your_cpanel_username/saraissac_core/`.
2. Ensure hidden files are visible (Click **Settings** top right -> check **Show Hidden Files (dotfiles)**).
3. If `.env` is not visible, rename `.env.example` to `.env`.
4. Right-click `.env` and click **Edit**.
5. Set:
   ```env
   APP_NAME="Sara & Issac"
   APP_ENV=production
   APP_KEY=base64:NbwJGG6HP8E96W/HbbK4uDMYMMRy2GU37ATYDGx17gg=
   APP_DEBUG=false
   APP_URL=https://yourdomain.com

   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=youruser_saraissac
   DB_USERNAME=youruser_dbuser
   DB_PASSWORD=your_database_password

   SESSION_DRIVER=file
   QUEUE_CONNECTION=sync
   FILESYSTEM_DISK=public
   ```
6. Click **Save Changes**.

---

### Step 6: One-Click Database & Storage Setup
You do **not** need SSH or terminal access on cPanel! A built-in deployment helper is included:

1. Open your web browser and visit:
   ```text
   https://yourdomain.com/cpanel-setup?key=saraissac2026
   ```
2. This automated route will immediately:
   - Create the `public_html/storage` symlink for uploaded product images and logos.
   - Run all database migrations into your cPanel MySQL database.
   - Seed default roles and store settings.
   - Compile and cache config, routes, and Blade templates.
3. You will receive a clean JSON response confirming:
   ```json
   {
       "status": "success",
       "message": "cPanel setup tasks completed successfully!"
   }
   ```

---

### Step 7: Create Your First Admin Account
Once the setup route finishes:
1. Visit: `https://yourdomain.com/register`
2. Create your admin account (Name, Email, Password).
3. To disable public registrations thereafter, simply delete or comment out the registration routes in `routes/auth.php`.
4. Visit `https://yourdomain.com/settings` to customize your store title, upload your favicon & logo, set JazzCash and bank accounts, and configure shipping & tax rules.

---

## Troubleshooting Common cPanel Issues

| Issue | Cause | Fix |
|---|---|---|
| **500 Internal Server Error** | Incorrect paths in `index.php` or missing `.env` | Check `public_html/index.php` paths to `saraissac_core` and ensure `.env` exists. |
| **Images 404 Not Found** | Storage symlink not created | Visit `https://yourdomain.com/cpanel-setup?key=saraissac2026` to generate the symlink. |
| **Mixed Content / HTTPS Warning** | Domain missing SSL certificate | In cPanel search **"AutoSSL"** or **"SSL/TLS Status"** and click **Run AutoSSL** for free Let's Encrypt certificate. |
| **Changes not reflecting** | Cached config or routes | Visit `https://yourdomain.com/cpanel-setup?key=saraissac2026` or clear cache in cPanel File Manager `saraissac_core/bootstrap/cache/`. |
