<?php

/**
 * Simple router untuk Egg Farm Management System
 * Ini adalah fallback ketika Laravel bootstrap error
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Serve static files (including HTML)
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    // Let PHP built-in server handle it
    return false;
}

// If requesting .html file, try to serve it
if (pathinfo($uri, PATHINFO_EXTENSION) === 'html') {
    $file = __DIR__ . $uri;
    if (file_exists($file)) {
        return false;
    }
}

// Route handling
switch ($uri) {
    case '/':
    case '/index.php':
        return include __DIR__ . '/welcome.html';
    
    case '/test.php':
        return include __DIR__ . '/test.php';
    
    case '/api/test':
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'ok',
            'message' => 'API is working',
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        exit;
    
    default:
        // Try Laravel
        try {
            require __DIR__ . '/index.php';
        } catch (Exception $e) {
            // Fallback to welcome page
            header('Location: /');
            exit;
        }
}
