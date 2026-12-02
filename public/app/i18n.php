<?php
declare(strict_types=1);

/** Loads all texts of one language from content/{lang}.json. */
function load_content(string $lang): array
{
    static $cache = [];
    if (!in_array($lang, SUPPORTED_LANGS, true)) {
        throw new InvalidArgumentException("Unsupported language: $lang");
    }
    if (!isset($cache[$lang])) {
        $raw = file_get_contents(CONTENT_DIR . "/$lang.json");
        if ($raw === false) {
            throw new RuntimeException("Content file missing for $lang");
        }
        $cache[$lang] = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    }
    return $cache[$lang];
}

/**
 * Picks the best supported language from an Accept-Language header.
 * Example: "ru-RU,ru;q=0.9,en;q=0.8" → "ru". Unknown → DEFAULT_LANG.
 */
function detect_lang(?string $header): string
{
    if ($header === null || trim($header) === '') {
        return DEFAULT_LANG;
    }
    $candidates = [];
    foreach (explode(',', $header) as $i => $part) {
        $pieces = array_map('trim', explode(';', $part));
        $tag    = strtolower($pieces[0]);
        $q      = 1.0;
        foreach (array_slice($pieces, 1) as $param) {
            if (str_starts_with($param, 'q=')) {
                $q = (float) substr($param, 2);
            }
        }
        $primary = explode('-', $tag)[0];
        if ($primary === 'kz') {
            $primary = 'kk'; // common mistake: country code instead of language code
        }
        if ($q > 0 && in_array($primary, SUPPORTED_LANGS, true)) {
            // keep original order for equal q values
            $candidates[] = ['lang' => $primary, 'q' => $q, 'i' => $i];
        }
    }
    if (!$candidates) {
        return DEFAULT_LANG;
    }
    usort($candidates, fn($a, $b) => [$b['q'], $a['i']] <=> [$a['q'], $b['i']]);
    return $candidates[0]['lang'];
}

/** Path of a page in a given language. */
function page_path(string $lang, string $page): string
{
    return match ($page) {
        'privacy' => "/$lang/privacy/",
        default   => "/$lang/",
    };
}

/** Absolute base URL (for canonical / hreflang). Prefers the configured value. */
function base_url(): string
{
    $configured = app_config()['base_url'] ?? '';
    if ($configured !== '') {
        return rtrim($configured, '/');
    }
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    if (!preg_match('/^[a-z0-9.-]+(:\d+)?$/i', $host)) {
        $host = 'localhost'; // ignore malformed Host headers
    }
    return (is_https() ? 'https://' : 'http://') . $host;
}
