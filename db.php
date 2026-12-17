<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();
require_once __DIR__ . '/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    exit('Database connection failed. Check db.php and start MySQL.');
}
$conn->set_charset('utf8mb4');
require_once __DIR__ . '/includes/functions.php';
