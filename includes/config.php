<?php
// includes/config.php

// Database Credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP password is empty
define('DB_NAME', 'dinesh_blog');

// Site Config
define('SITE_URL', 'http://localhost/Dynami_blog'); // Updated to match folder name
define('SITE_NAME', 'Dinesh Official Exporter');

// Error Reporting (Turn off for production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start Session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>