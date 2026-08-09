<?php
/**
 * db.php
 * ---------------------------------------------------------
 * CryptoGen - Database Connection
 * ---------------------------------------------------------
 * This file creates a single PDO connection to PostgreSQL
 * that every other PHP file can reuse by doing:
 *
 *      require_once 'db.php';
 *
 * and then using the $pdo variable.
 *
 * IMPORTANT:
 *  - Credentials live ONLY here, on the server side, in PHP.
 *  - They are never sent to the browser or exposed in JavaScript.
 *  - Change the constants below to match your local PostgreSQL setup.
 * ---------------------------------------------------------
 */

// ----- Developer-configurable database settings -----
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'lab_login');
define('DB_USER', 'postgres');
define('DB_PASS', 'krys2002'); // <-- change this

// Build the PDO DSN (Data Source Name) for PostgreSQL
$dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        // Throw exceptions on errors instead of silent failures
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        // Return rows as associative arrays (['username' => 'juan'])
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        // Use real prepared statements (safer against SQL injection)
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    // Never show raw database errors to normal users.
    // Log the real error for the developer, show a generic message instead.
    error_log('Database connection failed: ' . $e->getMessage());
    die('Sorry, something went wrong while connecting to the database. Please try again later.');
}