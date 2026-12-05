<?php
/**
 * Vercel entry point (PHP runtime "vercel-php"). vercel.json sends every request except
 * /assets/* here; this file mirrors public/.htaccess and then runs the normal front controller.
 */
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// Internal code, content files and dotfiles are never served (same rules as .htaccess).
if (preg_match('#^/(app|content|api|public|docs|tests|scripts|sql)(/|$)#', $path) || preg_match('#(^|/)\.#', $path)
    || preg_match('#\.(json|md|sql|sh|log|php|ini)$#', $path)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    echo 'Forbidden';
    return;
}

// Vercel's edge sets the real client address; PHP's built-in server only sees 127.0.0.1.
$realIp = $_SERVER['HTTP_X_REAL_IP'] ?? trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')[0]);
if ($realIp !== '' && filter_var($realIp, FILTER_VALIDATE_IP)) {
    $_SERVER['REMOTE_ADDR'] = $realIp;
}

putenv('SITE_CONFIG=' . __DIR__ . '/config.vercel.php');
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/../public/index.php';
