<?php
require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;   // ← これだけでOK（use \ORM; は削除）

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

ORM::configure("mysql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_NAME']};charset={$_ENV['DB_CHARSET']}");
ORM::configure('username', $_ENV['DB_USER']);
ORM::configure('password', $_ENV['DB_PASS']);
ORM::configure('driver_options', [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
ORM::configure('return_result_sets', true);
ORM::configure('logging', true);