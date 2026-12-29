<?php
/**
 * Copy this file to config.php and fill in your local credentials.
 * config.php is ignored by git and must never be committed.
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'lost_and_found');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
