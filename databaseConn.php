<?php
// Settings come from environment variables; the defaults suit a local MySQL install.
$serverName = getenv('DB_HOST') ?: '127.0.0.1';
$database = getenv('DB_NAME') ?: 'borrow_my_charger';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

try {
    $conn = new PDO("mysql:host=$serverName;dbname=$database;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Could not connect to the database.');
}
