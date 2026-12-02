<?php
declare(strict_types=1);

/**
 * Maps a URL path + HTTP method to a route. Pure function (no side effects) so it can be unit-tested.
 *
 * Route shapes:
 *   ['type' => 'detect']                                         "/" → choose language
 *   ['type' => 'redirect', 'location' => string, 'status' => int]
 *   ['type' => 'contact', 'lang' => string]                       POST /{lang}/contact
 *   ['type' => 'page', 'page' => home|privacy|notfound, 'lang' => ?string, 'status' => int]
 */
function resolve_route(string $path, string $method): array
{
    $method = strtoupper($method);
    $read   = in_array($method, ['GET', 'HEAD'], true);

    if ($path === '' || $path === '/' || $path === '/index.php') {
        return $read
            ? ['type' => 'detect']
            : ['type' => 'page', 'page' => 'notfound', 'lang' => null, 'status' => 405, 'allow' => 'GET, HEAD'];
    }

    if (!preg_match('#^/(kk|ru|en)(/.*)?$#', $path, $m)) {
        return ['type' => 'page', 'page' => 'notfound', 'lang' => null, 'status' => 404];
    }

    $lang = $m[1];
    $rest = $m[2] ?? '';

    switch ($rest) {
        case '':
            return ['type' => 'redirect', 'location' => "/$lang/", 'status' => 301];
        case '/':
            return $read
                ? ['type' => 'page', 'page' => 'home', 'lang' => $lang, 'status' => 200]
                : ['type' => 'page', 'page' => 'notfound', 'lang' => $lang, 'status' => 405, 'allow' => 'GET, HEAD'];
        case '/privacy':
            return ['type' => 'redirect', 'location' => "/$lang/privacy/", 'status' => 301];
        case '/privacy/':
            return $read
                ? ['type' => 'page', 'page' => 'privacy', 'lang' => $lang, 'status' => 200]
                : ['type' => 'page', 'page' => 'notfound', 'lang' => $lang, 'status' => 405, 'allow' => 'GET, HEAD'];
        case '/contact':
        case '/contact/':
            return $method === 'POST'
                ? ['type' => 'contact', 'lang' => $lang]
                : ['type' => 'redirect', 'location' => "/$lang/#contact", 'status' => 302];
        default:
            return ['type' => 'page', 'page' => 'notfound', 'lang' => $lang, 'status' => 404];
    }
}
