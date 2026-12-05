<?php
declare(strict_types=1);

/** Per-request nonce for the single inline script (theme initialisation). */
function csp_nonce(): string
{
    static $nonce = null;
    return $nonce ??= base64_encode(random_bytes(16));
}

function send_security_headers(): void
{
    $nonce = csp_nonce();
    header_remove('X-Powered-By'); // R-11: do not advertise the PHP version
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-$nonce'; "
        . "style-src 'self'; img-src 'self'; font-src 'self'; connect-src 'self'; "
        . "form-action 'self'; frame-ancestors 'none'; base-uri 'self'; object-src 'none'");
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()');
    if (is_https()) {
        header('Strict-Transport-Security: max-age=31536000');
    }
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
        || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
}

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_name('mi_sid');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    $cfg = app_config();
    $secret = $cfg['session_secret'] ?? null;
    if (($cfg['session_store'] ?? 'files') === 'cookie' && is_string($secret) && strlen($secret) >= 32) {
        // Serverless hosting (Vercel) has no shared disk between instances: keep the small session
        // in an encrypted, authenticated cookie instead of a server file.
        ini_set('session.serialize_handler', 'php_serialize');
        ini_set('session.use_cookies', '0'); // the encrypted cookie is the only cookie (no separate session ID)
        session_set_save_handler(new CookieSessionHandler($secret, is_https()), true);
    }
    session_start();
}

/** Writes the session before the response body is sent (needed by the cookie store, harmless for files). */
function save_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }
}

/**
 * Session data stored client-side in one cookie, encrypted and authenticated with libsodium
 * (XSalsa20-Poly1305). The visitor cannot read or change it; a modified cookie is ignored.
 */
final class CookieSessionHandler implements SessionHandlerInterface
{
    public const COOKIE = 'mi_s';
    private const MAX_BYTES = 3000; // stay well under the 4 KB cookie limit
    private string $key;
    private string $loaded = '';

    public function __construct(string $secret, private bool $secure)
    {
        $this->key = hash('sha256', 'session|' . $secret, true);
    }

    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }
    public function gc(int $max_lifetime): int|false { return 0; }

    public function read(string $id): string|false
    {
        $this->loaded = self::decrypt($_COOKIE[self::COOKIE] ?? '', $this->key);
        return $this->loaded;
    }

    public function write(string $id, string $data): bool
    {
        if ($data === $this->loaded) {
            return true;
        }
        if (strlen($data) > self::MAX_BYTES) {
            // Only a long rejected message can be this big: drop it from the "old input" flash.
            $arr = unserialize($data, ['allowed_classes' => false]);
            if (is_array($arr)) {
                unset($arr['contact_flash']['old']['message']);
                $data = serialize($arr);
            }
        }
        $this->send(self::encrypt($data, $this->key), 0);
        return true;
    }

    public function destroy(string $id): bool
    {
        $this->send('', time() - 3600);
        return true;
    }

    private function send(string $value, int $expires): void
    {
        if (!headers_sent()) {
            setcookie(self::COOKIE, $value, [
                'expires' => $expires, 'path' => '/', 'secure' => $this->secure,
                'httponly' => true, 'samesite' => 'Lax',
            ]);
        }
    }

    public static function encrypt(string $plain, string $key): string
    {
        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        return rtrim(strtr(base64_encode($nonce . sodium_crypto_secretbox($plain, $nonce, $key)), '+/', '-_'), '=');
    }

    public static function decrypt(string $cookie, string $key): string
    {
        $raw = base64_decode(strtr($cookie, '-_', '+/'), true);
        if ($raw === false || strlen($raw) <= SODIUM_CRYPTO_SECRETBOX_NONCEBYTES + SODIUM_CRYPTO_SECRETBOX_MACBYTES) {
            return '';
        }
        $plain = sodium_crypto_secretbox_open(
            substr($raw, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),
            substr($raw, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),
            $key
        );
        return $plain === false ? '' : $plain;
    }
}

function csrf_token(): string
{
    start_secure_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_valid(mixed $token): bool
{
    start_secure_session();
    return is_string($token)
        && !empty($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $token);
}

function rotate_csrf_token(): void
{
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
