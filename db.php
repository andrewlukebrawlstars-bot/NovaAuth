<?php
declare(strict_types=1);

$DB_HOST = '127.0.0.1';
$DB_NAME = 'modern_auth';
$DB_USER = 'root';
$DB_PASS = ''; // pune parola ta

$dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";

try {
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);
} catch (Throwable $e) {
  http_response_code(500);
  echo "DB connection failed.";
  exit;
}




