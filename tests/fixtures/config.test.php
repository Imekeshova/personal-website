<?php
// Test configuration: SQLite file instead of MySQL. Path given by env TEST_DB.
return [
    'base_url' => 'http://localhost:8080',
    'db'       => ['dsn' => 'sqlite:' . (getenv('TEST_DB') ?: sys_get_temp_dir() . '/pw-site.sqlite')],
    'ip_salt'  => 'test-salt-0123456789abcdef',
];
