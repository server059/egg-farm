<?php

/**
 * Simple development server for Egg Farm Management System
 * This bypasses Laravel artisan serve issues
 */

$host = '127.0.0.1';
$port = 8000;
$root = __DIR__ . '/public';

// Check if file exists in public directory
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = $root . $uri;

if ($uri !== '/' && file_exists($file)) {
    return false;
}

// Load Laravel
require_once $root . '/index.php';
