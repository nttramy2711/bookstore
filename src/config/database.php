<?php
/**
 * Database connection for the Bookstore demo.
 * PHP 5.6 compatible.
 */
$dbHost = getenv('DB_HOST') ? getenv('DB_HOST') : 'db';
$dbPort = getenv('DB_PORT') ? getenv('DB_PORT') : '3306';
$dbName = getenv('DB_NAME') ? getenv('DB_NAME') : 'bookstore';
$dbUser = getenv('DB_USER') ? getenv('DB_USER') : 'bookstore_user';
$dbPassword = getenv('DB_PASSWORD') ? getenv('DB_PASSWORD') : 'bookstore123';

try {
    $dsn = 'mysql:host=' . $dbHost . ';port=' . $dbPort . ';dbname=' . $dbName . ';charset=utf8';
    $pdo = new PDO($dsn, $dbUser, $dbPassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    http_response_code(500);
    die('Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
