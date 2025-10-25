# 🐔 Egg Farm Management System

A comprehensive Laravel-based application for managing egg farm operations including barns, production lines, egg production tracking, feeds, sales, and expenses.

## 📋 Project Structure

```
eggfarm/
├── app/
│   ├── Console/              # Console commands
│   ├── Exceptions/           # Exception handlers
│   ├── Http/
│   │   ├── Controllers/      # Web and API controllers
│   │   ├── Middleware/       # HTTP middleware
│   │   └── Kernel.php        # HTTP kernel
│   ├── Models/               # Eloquent models
│   ├── Providers/            # Service providers
│   └── ...
├── bootstrap/                # Bootstrap files
├── config/                   # Configuration files
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── public/                   # Public assets
├── resources/
│   ├── js/                   # JavaScript/Vue files
│   └── views/                # Blade templates
├── routes/                   # Route definitions
├── storage/                  # Logs, cache, uploads
├── .env                      # Environment configuration
├── .env.example              # Example environment file
├── artisan                   # Laravel CLI
├── composer.json             # PHP dependencies
├── package.json              # Node dependencies
└── vite.config.js            # Vite configuration
```

## ✨ What is Included

### Database
- **Migrations**: barns, lines, egg_productions, feeds, sales, expenses tables
- **Seeders**: BarnSeeder for initial data

### Models
- `Barn` - Farm barn/facility management
- `Line` - Production lines within barns
- `EggProduction` - Daily egg production tracking

### Controllers
- **API Controllers**: RESTful endpoints for all resources
- **Web Controllers**: Traditional web routes

### Configuration
- Database configuration
- Cache, queue, session configuration
- Authentication and authorization setup
- Logging configuration

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.1+
- Composer
- Node.js & npm
- MySQL/MariaDB

### Step 1: Install PHP Dependencies
```bash
composer install
```

### Step 2: Install Node Dependencies
```bash
npm install
```

### Step 3: Generate Application Key
```bash
php artisan key:generate
```

### Step 4: Configure Database
Edit `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eggfarm
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Run Migrations
```bash
php artisan migrate
```

### Step 6: Seed Initial Data (Optional)
```bash
php artisan db:seed --class=BarnSeeder
```

### Step 7: Build Assets
```bash
npm run dev      # Development with hot reload
npm run build    # Production build
```

### Step 8: Start Development Server
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## 📚 API Endpoints

### Barns
- `GET /api/barns` - List all barns
- `POST /api/barns` - Create new barn
- `GET /api/barns/{id}` - Get barn details
- `PUT /api/barns/{id}` - Update barn
- `DELETE /api/barns/{id}` - Delete barn

### Lines
- `GET /api/lines` - List all lines
- `POST /api/lines` - Create new line
- `GET /api/lines/{id}` - Get line details
- `PUT /api/lines/{id}` - Update line
- `DELETE /api/lines/{id}` - Delete line

### Egg Production
- `GET /api/egg-productions` - List all productions
- `POST /api/egg-productions` - Create new production record
- `GET /api/egg-productions/{id}` - Get production details
- `PUT /api/egg-productions/{id}` - Update production
- `DELETE /api/egg-productions/{id}` - Delete production

## 🔧 Configuration Files

- `config/app.php` - Application configuration
- `config/database.php` - Database configuration
- `config/cache.php` - Cache configuration
- `config/queue.php` - Queue configuration
- `config/session.php` - Session configuration
- `config/auth.php` - Authentication configuration
- `config/filesystems.php` - File storage configuration
- `config/logging.php` - Logging configuration

## 📝 Environment Variables

See `.env.example` for all available environment variables. Key variables:

- `APP_NAME` - Application name
- `APP_ENV` - Environment (local, production)
- `APP_DEBUG` - Debug mode
- `APP_URL` - Application URL
- `DB_*` - Database credentials
- `CACHE_DRIVER` - Cache driver
- `QUEUE_CONNECTION` - Queue driver

## 🛠️ Development

### Running Tests
```bash
php artisan test
```

### Tinker (Interactive Shell)
```bash
php artisan tinker
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📦 Dependencies

### PHP Packages
- Laravel Framework 10.x
- Laravel Tinker

### Node Packages
- Vue 3
- Vite
- Axios
- Laravel Vite Plugin

## 📄 License

This project is open source and available under the MIT License.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📞 Support

For issues and questions, please open an issue on the repository.
