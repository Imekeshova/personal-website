<?php
/**
 * Front controller: every page request goes through this file.
 * Apache (.htaccess) or tests/dev-router.php forward non-file requests here.
 */
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

try {
    $path   = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    $route  = resolve_route($path, $method);

    switch ($route['type']) {
        case 'detect':
            // Entry page: choose a language (the browser's language is suggested), then fly in.
            render_page('gate', detect_lang($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? null), 200);
            break;

        case 'redirect':
            redirect($route['location'], $route['status']);
            break;

        case 'contact':
            redirect(handle_contact_post($route['lang'], $_POST), 303);
            break;

        case 'page':
        default:
            $lang = $route['lang'] ?? detect_lang($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? null);
            if (isset($route['allow'])) {
                header('Allow: ' . $route['allow']);
            }
            render_page($route['page'], $lang, $route['status']);
    }
} catch (Throwable $e) {
    error_log('[site] ' . get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
    }
    // Minimal, dependency-free fallback page (no technical details are shown).
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>Error</title><body>'
        . '<h1>Something went wrong</h1><p>Қате орын алды · Произошла ошибка · Please try again later.</p>'
        . '<p><a href="/">Home</a></p></body></html>';
}
