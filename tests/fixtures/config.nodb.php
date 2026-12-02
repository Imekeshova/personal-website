<?php
// Simulates a broken database (used to test graceful failure, AC-12).
return ['db' => ['dsn' => 'mysql:host=127.0.0.1;port=1;dbname=none', 'user' => 'x', 'pass' => 'x']];
