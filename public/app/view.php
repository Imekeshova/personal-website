<?php
declare(strict_types=1);

/** HTML-escape helper used in every template. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
}

/** Renders a template file with the given variables and returns the HTML. */
function render_template(string $name, array $vars): string
{
    $file = APP_DIR . "/templates/$name.php";
    extract($vars, EXTR_SKIP);
    ob_start();
    require $file;
    return (string) ob_get_clean();
}

/** Cache-busting URL for a static asset. */
function asset(string $path): string
{
    $file = dirname(APP_DIR) . '/' . ltrim($path, '/');
    $v    = is_file($file) ? (string) filemtime($file) : SITE_VERSION;
    return '/' . ltrim($path, '/') . '?v=' . $v;
}

/** Builds the full page (layout + body) and sends it. */
function render_page(string $page, string $lang, int $status = 200): void
{
    $c = load_content($lang);

    $vars = ['c' => $c, 'lang' => $lang, 'page' => $page];

    if ($page === 'gate') {
        $vars['all'] = array_combine(SUPPORTED_LANGS, array_map('load_content', SUPPORTED_LANGS));
    }
    if ($page === 'home') {
        $vars['flash'] = take_contact_flash();
        $vars['csrf']  = csrf_token();
        $_SESSION['form_rendered_at'] ??= time(); // R-1: a re-rendered form must not restart the 3 s trap
    }

    [$title, $description] = match ($page) {
        'home', 'gate' => [$c['meta']['title'], $c['meta']['description']],
        'privacy' => [$c['privacy']['meta_title'], $c['privacy']['meta_description']],
        default   => [$c['notfound']['meta_title'], $c['notfound']['text']],
    };

    $body = render_template($page, $vars);
    $html = render_template('layout', $vars + [
        'title'       => $title,
        'description' => $description,
        'body'        => $body,
        'indexable'   => $status === 200,
    ]);

    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');
    header('Content-Language: ' . $lang);
    header('Cache-Control: ' . ($page === 'home' ? 'no-store' : 'no-cache'));
    header('Vary: Accept-Language');
    send_security_headers();
    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
        echo $html;
    }
}
