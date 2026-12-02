<?php
/**
 * Copy this file to config.php (same folder) and fill in the values from the
 * InfinityFree control panel → MySQL Databases. config.php is git-ignored.
 * NEVER commit real credentials.
 */
return [
    // Public URL of the site, without trailing slash (used for canonical / hreflang links).
    'base_url' => 'https://YOUR-SUBDOMAIN.freedev.app',

    'db' => [
        // Example for InfinityFree: mysql:host=sql123.infinityfree.com;dbname=if0_12345678_site;charset=utf8mb4
        'dsn'  => 'mysql:host=SQL_HOST;dbname=DB_NAME;charset=utf8mb4',
        'user' => 'DB_USER',
        'pass' => 'DB_PASSWORD',
    ],

    // Random secret (≥ 16 chars) used to hash IP addresses, e.g. output of: php -r "echo bin2hex(random_bytes(16));"
    // The form refuses to store messages while this is still the placeholder (R-8).
    'ip_salt' => 'CHANGE_ME_TO_A_RANDOM_STRING',
];
