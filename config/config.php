<?php
declare(strict_types=1);

const APP_NAME = 'Wisata Majalengka';
const DB_DRIVER = $_ENV['DB_DRIVER'] ?? getenv('DB_DRIVER') ?: 'mysql';
const DB_HOST = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: '127.0.0.1';
const DB_PORT = $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?: '3306';
const DB_NAME = $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?: 'wisata_majalengka';
const DB_USER = $_ENV['DB_USER'] ?? getenv('DB_USER') ?: 'root';
const DB_PASS = $_ENV['DB_PASS'] ?? getenv('DB_PASS') ?: '';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/database.php';
require_once dirname(__DIR__) . '/app/helpers.php';
