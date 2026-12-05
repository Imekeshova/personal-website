<?php
declare(strict_types=1);

define('APP_DIR', __DIR__);
define('CONTENT_DIR', dirname(__DIR__) . '/content');

const SUPPORTED_LANGS = ['kk', 'ru', 'en'];
const DEFAULT_LANG    = 'kk';
const LANG_NAMES      = ['kk' => 'Қазақша', 'ru' => 'Русский', 'en' => 'English'];
const SITE_VERSION    = '1.0.0';

// Never show errors to visitors; log them instead.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
mb_internal_encoding('UTF-8');

require_once APP_DIR . '/router.php';
require_once APP_DIR . '/i18n.php';
require_once APP_DIR . '/security.php';
require_once APP_DIR . '/view.php';
require_once APP_DIR . '/contact.php';

/** Site configuration (DB credentials etc.). The real file is git-ignored. */
function app_config(): array
{
    static $config = null;
    if ($config === null) {
        $file   = getenv('SITE_CONFIG') ?: APP_DIR . '/config.php';
        $config = is_file($file) ? (array) require $file : [];
    }
    return $config;
}

function redirect(string $location, int $status = 302): void
{
    save_session();
    header('Location: ' . $location, true, $status);
    header('Cache-Control: no-store');
}
