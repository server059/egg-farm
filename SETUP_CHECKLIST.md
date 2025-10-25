# ✅ Setup Checklist

Berikut adalah langkah-langkah yang perlu Anda lakukan untuk menjalankan aplikasi:

## 1️⃣ Install Dependencies

### PHP Dependencies
```bash
composer install
```

### Node Dependencies
```bash
npm install
```

## 2️⃣ Generate Application Key
```bash
php artisan key:generate
```

## 3️⃣ Configure Database

Edit file `.env` dan sesuaikan dengan konfigurasi database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eggfarm
DB_USERNAME=root
DB_PASSWORD=
```

Atau jika menggunakan SQLite:
```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

## 4️⃣ Create Database

Buat database baru di MySQL:
```sql
CREATE DATABASE eggfarm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## 5️⃣ Run Migrations

```bash
php artisan migrate
```

## 6️⃣ Seed Database (Optional)

```bash
php artisan db:seed --class=BarnSeeder
```

## 7️⃣ Build Frontend Assets

### Development (dengan hot reload)
```bash
npm run dev
```

### Production
```bash
npm run build
```

## 8️⃣ Start Development Server

Buka terminal baru dan jalankan:
```bash
php artisan serve
```

Aplikasi akan tersedia di: **http://localhost:8000**

## ✨ Struktur File yang Sudah Dibuat

### ✅ Root Files
- `composer.json` - PHP dependencies
- `package.json` - Node dependencies
- `.env` - Environment configuration
- `.env.example` - Example environment
- `artisan` - Laravel CLI
- `vite.config.js` - Vite configuration
- `.gitignore` - Git ignore rules

### ✅ Folders
- `app/` - Application code
  - `Http/Controllers/` - Controllers
  - `Http/Middleware/` - Middleware
  - `Models/` - Eloquent models
  - `Providers/` - Service providers
  - `Console/` - Console commands
  - `Exceptions/` - Exception handlers

- `bootstrap/` - Bootstrap files
- `config/` - Configuration files
- `database/` - Migrations & seeders
- `public/` - Public assets
- `resources/` - Views & JS
- `routes/` - Route definitions
- `storage/` - Logs, cache, uploads

### ✅ Config Files
- `config/app.php`
- `config/database.php`
- `config/cache.php`
- `config/queue.php`
- `config/session.php`
- `config/auth.php`
- `config/filesystems.php`
- `config/logging.php`

## 🚀 Next Steps

1. ✅ Install dependencies (`composer install` & `npm install`)
2. ✅ Generate key (`php artisan key:generate`)
3. ✅ Configure database in `.env`
4. ✅ Create database
5. ✅ Run migrations (`php artisan migrate`)
6. ✅ Build assets (`npm run dev`)
7. ✅ Start server (`php artisan serve`)

## 📚 Useful Commands

```bash
# Database
php artisan migrate              # Run migrations
php artisan migrate:rollback    # Rollback migrations
php artisan db:seed             # Run seeders
php artisan db:seed --class=BarnSeeder  # Run specific seeder

# Cache & Config
php artisan cache:clear         # Clear cache
php artisan config:clear        # Clear config cache
php artisan view:clear          # Clear view cache

# Development
php artisan tinker              # Interactive shell
php artisan serve               # Start dev server
npm run dev                      # Build assets with hot reload
npm run build                    # Build for production

# Testing
php artisan test                # Run tests
```

## 🆘 Troubleshooting

### "No application key has been generated yet"
```bash
php artisan key:generate
```

### "SQLSTATE[HY000]: General error: 1030 Got error..."
Pastikan database sudah dibuat dan credentials di `.env` benar.

### "npm: command not found"
Install Node.js dari https://nodejs.org/

### "composer: command not found"
Install Composer dari https://getcomposer.org/

## 📞 Need Help?

Baca dokumentasi lengkap di `README.md`
