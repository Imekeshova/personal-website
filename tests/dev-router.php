<?php
/**
 * Router for PHP's built-in server that mirrors public/.htaccess:
 * - /app/ and /content/ and dotfiles → 403
 * - existing static files → served directly
 * - everything else → index.php (front controller)
 */
$public = realpath(__DIR__ . '/../public');
$path   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

if (preg_match('#^/(app|content)(/|$)#', $path) || preg_match('#(^|/)\.#', $path)
    || preg_match('#\.(json|md|sql|sh|log)$#', $path)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}
$file = realpath($public . $path);
if ($path !== '/' && $file !== false && str_starts_with($file, $public) && is_file($file)) {
    return false; // let the built-in server send the static file
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require $public . '/index.php';
