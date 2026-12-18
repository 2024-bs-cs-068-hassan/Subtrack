<?php
// Central database settings (XAMPP defaults). Never exposed to the browser.
const DB_HOST = 'localhost';
const DB_NAME = 'subtrack_db';
const DB_USER = 'root';
const DB_PASS = '';
const DB_PORT = 3306;
const APP_TIMEZONE = 'UTC'; // change to your timezone, e.g. 'Europe/London'
date_default_timezone_set(APP_TIMEZONE);

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER, DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
            );
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            header('Content-Type: application/json');
            exit(json_encode(['error' => 'Cannot connect to the database. Is MySQL running and subtrack.sql imported?']));
        }
    }
    return $pdo;
}
