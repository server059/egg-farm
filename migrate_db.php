<?php

require __DIR__ . '/vendor/autoload.php';

// Load .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Create PDO connection
$host = $_ENV['DB_HOST'] ?? '127.0.0.1';
$database = $_ENV['DB_DATABASE'] ?? 'eggfarm';
$username = $_ENV['DB_USERNAME'] ?? 'root';
$password = $_ENV['DB_PASSWORD'] ?? '';

try {
    $pdo = new PDO(
        "mysql:host=$host",
        $username,
        $password
    );
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // Connect to the database
    $pdo = new PDO(
        "mysql:host=$host;dbname=$database",
        $username,
        $password
    );
    
    echo "✅ Database created successfully!\n\n";
    
    // Create tables
    $migrations = [
        // users table
        "CREATE TABLE IF NOT EXISTS users (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            email_verified_at TIMESTAMP NULL,
            password VARCHAR(255) NOT NULL,
            remember_token VARCHAR(100) NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // barns table
        "CREATE TABLE IF NOT EXISTS barns (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            location VARCHAR(255) NULL,
            capacity INT NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // lines table
        "CREATE TABLE IF NOT EXISTS lines (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            barn_id BIGINT UNSIGNED NOT NULL,
            name VARCHAR(255) NOT NULL,
            capacity INT NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL,
            FOREIGN KEY (barn_id) REFERENCES barns(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // egg_productions table
        "CREATE TABLE IF NOT EXISTS egg_productions (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            line_id BIGINT UNSIGNED NOT NULL,
            user_id BIGINT UNSIGNED NULL,
            date DATE NOT NULL,
            eggs_collected INT NOT NULL DEFAULT 0,
            dead_chickens INT NULL DEFAULT 0,
            note TEXT NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL,
            UNIQUE KEY unique_line_date (line_id, date),
            FOREIGN KEY (line_id) REFERENCES lines(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // password_reset_tokens table
        "CREATE TABLE IF NOT EXISTS password_reset_tokens (
            email VARCHAR(255) PRIMARY KEY,
            token VARCHAR(255) NOT NULL,
            created_at TIMESTAMP NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        
        // sessions table
        "CREATE TABLE IF NOT EXISTS sessions (
            id VARCHAR(255) PRIMARY KEY,
            user_id BIGINT UNSIGNED NULL,
            ip_address VARCHAR(45) NULL,
            user_agent TEXT NULL,
            payload LONGTEXT NOT NULL,
            last_activity INT NOT NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL,
            INDEX sessions_user_id_index (user_id),
            INDEX sessions_last_activity_index (last_activity)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];
    
    foreach ($migrations as $sql) {
        $pdo->exec($sql);
    }
    
    echo "✅ All tables created successfully!\n\n";
    echo "📊 Tables created:\n";
    echo "  - users\n";
    echo "  - barns\n";
    echo "  - lines\n";
    echo "  - egg_productions\n";
    echo "  - password_reset_tokens\n";
    echo "  - sessions\n\n";
    
    echo "🎉 Database migration complete!\n";
    echo "Next steps:\n";
    echo "  1. Run: npm run dev\n";
    echo "  2. Run: php artisan serve\n";
    echo "  3. Access: http://localhost:8000\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
