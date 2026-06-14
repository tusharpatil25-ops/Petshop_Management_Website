<?php
/**
 * Pet Shop Management System - Configuration
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'petshop_management');

define('APP_NAME', 'Pet Shop Management');
define('APP_VERSION', '2.0');

// Valid login credentials (username => password)
define('VALID_USERS', json_encode([
    'admin' => 'admin123',
    'ishu'  => '123',
    'abcd'  => '123',
]));

// Low stock threshold for inventory alerts
define('LOW_STOCK_THRESHOLD', 5);
