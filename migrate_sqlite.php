<?php

// Create SQLite database
$dbPath = __DIR__ . '/database/database.sqlite';

// Create database directory if not exists
if (!is_dir(__DIR__ . '/database')) {
    mkdir(__DIR__ . '/database', 0755, true);
}

try {
    $pdo = new PDO("sqlite:$dbPath");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ SQLite database created at: $dbPath\n\n";
    
    // Create tables
    $migrations = [
        // users table
        "CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT UNIQUE NOT NULL,
            email_verified_at TIMESTAMP NULL,
            password TEXT NOT NULL,
            remember_token TEXT NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )",
        
        // barns table
        "CREATE TABLE IF NOT EXISTS barns (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            location TEXT NULL,
            capacity INTEGER NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )",
        
        // lines table
        "CREATE TABLE IF NOT EXISTS lines (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            barn_id INTEGER NOT NULL,
            name TEXT NOT NULL,
            capacity INTEGER NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL,
            FOREIGN KEY (barn_id) REFERENCES barns(id) ON DELETE CASCADE
        )",
        
        // egg_productions table
        "CREATE TABLE IF NOT EXISTS egg_productions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            line_id INTEGER NOT NULL,
            user_id INTEGER NULL,
            date DATE NOT NULL,
            eggs_collected INTEGER NOT NULL DEFAULT 0,
            dead_chickens INTEGER NULL DEFAULT 0,
            note TEXT NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL,
            UNIQUE (line_id, date),
            FOREIGN KEY (line_id) REFERENCES lines(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )",
        
        // password_reset_tokens table
        "CREATE TABLE IF NOT EXISTS password_reset_tokens (
            email TEXT PRIMARY KEY,
            token TEXT NOT NULL,
            created_at TIMESTAMP NULL
        )",
        
        // sessions table
        "CREATE TABLE IF NOT EXISTS sessions (
            id TEXT PRIMARY KEY,
            user_id INTEGER NULL,
            ip_address TEXT NULL,
            user_agent TEXT NULL,
            payload TEXT NOT NULL,
            last_activity INTEGER NOT NULL,
            created_at TIMESTAMP NULL,
            updated_at TIMESTAMP NULL
        )"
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
    
    echo "🎉 Database migration complete!\n\n";
    echo "📝 Update your .env file:\n";
    echo "  DB_CONNECTION=sqlite\n";
    echo "  DB_DATABASE=" . $dbPath . "\n\n";
    
    echo "Next steps:\n";
    echo "  1. Run: npm run dev\n";
    echo "  2. Run: php artisan serve\n";
    echo "  3. Access: http://localhost:8000\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
