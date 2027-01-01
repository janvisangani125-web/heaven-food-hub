<?php
/**
 * Heaven Food Hub - Backend Configuration File
 * BCA Final Year Project
 */

// Database Configuration Parameters
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'heaven_food_hub');

// Application Constants
define('SITE_NAME', 'Heaven Food Hub');
define('SITE_URL', 'http://localhost/heaven_food_hub/frontend/');
define('ADMIN_URL', 'http://localhost/heaven_food_hub/backend/admin/');
define('CURRENCY', '₹');

// Error Reporting Configuration
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Default Timezone
date_default_timezone_set('Asia/Kolkata');
?>
