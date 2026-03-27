# Laravel TALL Starter Kit

A beautiful, functional, and fully configured Laravel starter template using the **TALL** Stack (Tailwind, Alpine.js, Laravel, and Livewire). 

This kit was cleanly extracted from a complex monolithic application and serves as an excellent foundation for any future project requiring an advanced multi-role Dashboard, system settings UI, audit logs, and highly interactive components.

## Features Included 🚀
- **TALL Stack Setup**: Pre-configured with Livewire 3 and TailwindCSS v3.
- **Dynamic RBAC (Spatie)**: Fully dynamic Database-driven Role and Permission mappings. Manage application access via beautiful UI components, no hardcoding required.
- **Dynamic Layout & Navigation**: Out of the box, hierarchical sidebar routing dynamically linked to Spatie Permission logic. Toggling visibility on the fly via UI.
- **System Logs**: Out-of-the-box `App\Models\AuditLog` tracking and components.
- **System Settings**: Pre-made dynamic system settings infrastructure featuring independent configuration UI cards.
- **Dynamic Theming**: Interactive, real-time CSS variable-based color theming. Change the entire application's primary brand scheme instantly from the Operator Dashboard without rebuilding or recompiling frontend assets.
- **Announcements**: Dynamic announcement broadcasting system module.

## Requirements
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL or PostgreSQL

## Installation & Setup

1. Copy `.env.example` to `.env`
   ```bash
   cp .env.example .env
   ```
2. Configure your database connection in the `.env` file.
3. Install PHP Dependencies:
   ```bash
   composer install
   ```
4. Install JavaScript Dependencies:
   ```bash
   npm install
   npm run build
   ```
5. Run Migrations & Seeders:
   ```bash
   php artisan migrate:fresh --seed
   ```
6. Start the local server:
   ```bash
   php artisan serve
   ```

## Default Credentials
By default, the seeder will provision the following administrator account:

**Email**: `admin@example.local`  
**Password**: `password123`  

## Usage Guide (Dynamic Elements)

### 1. Managing Users & Roles
Navigate to `Administration -> Manajemen Role` or `Manajemen Permission`.
- **Permissions**: These are atomic rights (e.g., `articles.create`).
- **Roles**: These are groups of permissions (e.g., `Author`).
- Creating a Role allows you to dynamically check off supported Permissions directly from the UI. Users inherit access based on their assigned Role.

### 2. Managing Dynamic Navigator
Navigate to `Administration -> Menu Navigator`.
- Instead of hardcoding `resources/views/layouts/navigation.blade.php`, simply register a Menu row.
- **Permission Requirement**: Provide the specific Spatie Permission string (e.g., `operator.roles.manage`). If the logged-in user lacks this permission, the Menu item will auto-hide.
- **Parent/Child Layouts**: Add drops downs by assigning a Parent ID. 

### 3. Personalizing the Visual Theme
Navigate to `Administration -> Pengaturan Sistem` (System Settings).
- Use the **Personalisasi Tema Visual** card to select an active color palette from the circular swatches.
- Themes are powered by robust native CSS Custom Properties (`hsl` variables) directly injected into the views.
- Changing the theme instantly applies globally across the application, requiring absolute zero `npm run build` or Vite recompilation.

---

## Deployment Guide 🚀

### A. Deploy to VPS (Ubuntu/Nginx)
1. **Clone Repository & Setup ENV**:
   ```bash
   git clone <your-repo-url> /var/www/tall-starter-kit
   cd /var/www/tall-starter-kit
   cp .env.example .env
   # Update database & app URL in .env
   ```
2. **Install Dependencies**:
   ```bash
   composer install --optimize-autoloader --no-dev
   npm install && npm run build
   ```
3. **Set Permissions & Caching**:
   ```bash
   chown -R www-data:www-data storage bootstrap/cache
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --force
   php artisan optimize
   ```
4. **Nginx Configuration**: Point the Web Root (`root /var/www/tall-starter-kit/public;`) in your Nginx Server Block.
5. **(Optional) Process Managers**: To run Laravel Queues continuously, configure PM2 or Supervisor (`php artisan queue:work --tries=3`).

### B. Deploy to cPanel (With Terminal / SSH Access)
If your Shared Hosting provider enables Terminal or SSH access, deployment is much cleaner:
1. **Upload Files**: Zip the project -> Upload to cPanel File Manager -> Extract. (Or use `git clone` if available).
2. **Setup Dependencies**: Open the cPanel Terminal and run:
   ```bash
   composer install --optimize-autoloader --no-dev
   npm install && npm run build
   ```
3. **Configure the Application**:
   - Duplicate `.env.example` to `.env` and fill in the database credentials from the cPanel MySQL Wizard.
   - Run standard Artisan commands from the Terminal:
     ```bash
     php artisan key:generate
     php artisan storage:link
     php artisan migrate --force --seed
     php artisan optimize
     ```
4. **Document Root**: Ensure your domain's **Document Root** in cPanel points to the `public/` directory (e.g., `/home/username/public_html/tall-starter-kit/public`).

### C. Deploy to cPanel (No SSH / Manual Upload)
If Terminal/SSH is completely disabled, follow this workaround pipeline:
1. **Prepare Build Locally (On your computer)**:
   We have natively provided a `Makefile` script to automatically compile dependencies and package your files into a clean `.zip` archive. Run this on your computer terminal:
   ```bash
   make cpanel-package
   ```
   *This will generate `tall_starter_kit-cpanel.zip`.*
2. **Upload Files**:
   - Using cPanel File Manager, upload and extract `tall_starter_kit-cpanel.zip` to your hosting environment.
   - **Crucial**: To serve files securely, change the Domain Document Root in cPanel to point to `/your-app-folder/public`. (If you cannot change the document root, you must isolate the `public/` contents into `public_html/` and update paths in `index.php`).
3. **Database Migration (Manual)**:
   - Export your local database into a `.sql` file using `phpMyAdmin` or TablePlus.
   - Create a new MySQL Database in cPanel and update the `.env` file credentials.
   - Open cPanel -> `phpMyAdmin`, select your new cloud database, and click **Import** to upload the `.sql` schema and data.
4. **No-SSH Artisan Commands via Web Routes**:
   Create a temporary web route to execute Artisan setup commands safely without a terminal:
   ```php
   // routes/web.php (temporary script, delete after loading)
   Route::get('/run-artisan', function () {
       \Illuminate\Support\Facades\Artisan::call('storage:link');
       \Illuminate\Support\Facades\Artisan::call('optimize:clear');
       \Illuminate\Support\Facades\Artisan::call('config:cache');
       \Illuminate\Support\Facades\Artisan::call('route:cache');
       \Illuminate\Support\Facades\Artisan::call('view:cache');
       return 'Setup completed successfully!';
   });
   ```
   Visit `yourdomain.com/run-artisan` to map storage and cache configs. **Delete the route immediately afterward.**

---

## Contributing & Upgrades 🤝

We welcome contributions! As an open-source project, please review our [CONTRIBUTING.md](CONTRIBUTING.md) for details on our code standards, PR guidelines, and how we ensure this Starter Kit remains cleanly upgradeable across major Laravel versions (e.g. Laravel 11, 12). 

Please note that we intentionally keep third-party dependencies to an absolute minimum so that core framework upgrades remain trivial and conflict-free over time.

Happy coding!
