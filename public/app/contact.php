<?php
declare(strict_types=1);

const CONTACT_NAME_MIN    = 2;
const CONTACT_NAME_MAX    = 80;
const CONTACT_MESSAGE_MIN = 10;
const CONTACT_MESSAGE_MAX = 2000;
const CONTACT_EMAIL_MAX   = 254;
const CONTACT_MIN_FILL_SECONDS = 3;   // faster submissions are treated as bots
const CONTACT_RATE_SECONDS     = 60;  // one message per minute per session
const CONTACT_IP_WINDOW_MINUTES = 10; // R-3: at most CONTACT_IP_MAX messages per IP hash in this window
const CONTACT_IP_MAX            = 3;
const CONTACT_RETENTION_DAYS    = 90; // R-4: privacy statement promises deletion within 90 days

/** Trims input, removes control characters (keeps new lines in the message). */
function normalize_contact_input(array $post): array
{
    $str = fn($v) => is_string($v) ? $v : '';
    $name    = preg_replace('/\s+/u', ' ', trim($str($post['name'] ?? ''))) ?? '';
    $email   = trim($str($post['email'] ?? ''));
    $message = str_replace("\r\n", "\n", trim($str($post['message'] ?? '')));
    $message = preg_replace('/[^\P{C}\n\t]/u', '', $message) ?? '';
    $name    = preg_replace('/\p{C}/u', '', $name) ?? '';

    return ['name' => $name, 'email' => $email, 'message' => $message];
}

/**
 * Returns a map field => error code. Empty array = valid.
 * The same rules are implemented in assets/js/main.js for instant feedback.
 */
function validate_contact(array $data): array
{
    $errors = [];
    $nameLen = mb_strlen($data['name']);
    if ($nameLen < CONTACT_NAME_MIN || $nameLen > CONTACT_NAME_MAX) {
        $errors['name'] = 'name';
    }
    if (mb_strlen($data['email']) > CONTACT_EMAIL_MAX
        || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'email';
    }
    $msgLen = mb_strlen($data['message']);
    if ($msgLen < CONTACT_MESSAGE_MIN || $msgLen > CONTACT_MESSAGE_MAX) {
        $errors['message'] = 'message';
    }
    return $errors;
}

/** Opens a PDO connection or returns null when the database is not configured / unreachable. */
function contact_db(): ?PDO
{
    $db = app_config()['db'] ?? null;
    if (!is_array($db) || empty($db['dsn'])) {
        return null;
    }
    try {
        return new PDO($db['dsn'], $db['user'] ?? null, $db['pass'] ?? null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT            => 5,
        ]);
    } catch (PDOException $e) {
        error_log('[contact] DB connection failed: ' . $e->getMessage());
        return null;
    }
}

function save_contact_message(PDO $pdo, array $data, string $lang, string $ipHash, ?int $now = null): void
{
    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (name, email, message, lang, ip_hash, created_at)
         VALUES (:name, :email, :message, :lang, :ip_hash, :created_at)'
    );
    $stmt->execute([
        ':name'       => $data['name'],
        ':email'      => $data['email'],
        ':message'    => $data['message'],
        ':lang'       => $lang,
        ':ip_hash'    => $ipHash,
        ':created_at' => gmdate('Y-m-d H:i:s', $now ?? time()),
    ]);
}

/** True when the configured salt is missing or still a placeholder (R-8). */
function ip_salt_is_weak(?string $salt): bool
{
    return $salt === null || strlen($salt) < 16 || stripos($salt, 'change') === 0 || stripos($salt, 'CHANGE_ME') !== false;
}

/**
 * IP address is never stored in clear text — only an HMAC with a secret salt, used for the
 * per-IP rate limit. Returns null when the salt is weak: then the form refuses to store data.
 */
function ip_hash(): ?string
{
    $salt = app_config()['ip_salt'] ?? null;
    if (ip_salt_is_weak(is_string($salt) ? $salt : null)) {
        error_log('[contact] ip_salt is missing or a placeholder — set a random value in config.php');
        return null;
    }
    return hash_hmac('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? ''), $salt);
}

/** R-3: how many messages this IP hash sent recently. */
function recent_messages_from(PDO $pdo, string $ipHash, int $now): int
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM contact_messages WHERE ip_hash = :h AND created_at > :since');
    $stmt->execute([':h' => $ipHash, ':since' => gmdate('Y-m-d H:i:s', $now - CONTACT_IP_WINDOW_MINUTES * 60)]);
    return (int) $stmt->fetchColumn();
}

/** R-4: delete messages older than the retention period (runs after each insert — no cron on free hosting). */
function purge_old_messages(PDO $pdo, int $now): int
{
    $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE created_at < :cutoff');
    $stmt->execute([':cutoff' => gmdate('Y-m-d H:i:s', $now - CONTACT_RETENTION_DAYS * 86400)]);
    return $stmt->rowCount();
}

/**
 * Handles POST /{lang}/contact. Stores the outcome as a one-time "flash" in the session and
 * returns the URL to redirect to (Post/Redirect/Get pattern, so a refresh never re-sends).
 */
function handle_contact_post(string $lang, array $post, ?int $now = null): string
{
    start_secure_session();
    $now  = $now ?? time();
    $data = normalize_contact_input($post);
    $flash = ['status' => null, 'errors' => [], 'old' => $data];

    $renderedAt = (int) ($_SESSION['form_rendered_at'] ?? 0);
    $lastSent   = (int) ($_SESSION['last_sent_at'] ?? 0);
    $honeypot   = is_string($post['website'] ?? null) ? trim($post['website']) : '';

    if (!csrf_valid($post['csrf'] ?? null)) {
        $flash['status'] = 'csrf';
    } elseif ($honeypot !== '') {
        // A hidden field was filled — a bot: pretend success, store nothing.
        $flash = ['status' => 'sent', 'errors' => [], 'old' => []];
    } elseif ($now - $renderedAt < CONTACT_MIN_FILL_SECONDS) {
        // R-1: too fast — ask to try again instead of a fake success (a person may resubmit quickly).
        $flash['status'] = 'rate';
    } elseif ($lastSent > 0 && $now - $lastSent < CONTACT_RATE_SECONDS) {
        $flash['status'] = 'rate';
    } elseif ($errors = validate_contact($data)) {
        $flash['status'] = 'invalid';
        $flash['errors'] = $errors;
    } else {
        $pdo = contact_db();
        $ipHash = ip_hash();
        if ($pdo === null || $ipHash === null) {
            $flash['status'] = 'unavailable';
        } else {
            try {
                if (recent_messages_from($pdo, $ipHash, $now) >= CONTACT_IP_MAX) {
                    $flash['status'] = 'rate';
                    $_SESSION['contact_flash'] = $flash;
                    return "/$lang/#contact";
                }
                save_contact_message($pdo, $data, $lang, $ipHash, $now);
                purge_old_messages($pdo, $now);
                $_SESSION['last_sent_at'] = $now;
                unset($_SESSION['form_rendered_at']); // next form gets a fresh time trap
                rotate_csrf_token();
                $flash = ['status' => 'sent', 'errors' => [], 'old' => []];
            } catch (PDOException $e) {
                error_log('[contact] Insert failed: ' . $e->getMessage());
                $flash['status'] = 'unavailable';
            }
        }
    }

    $_SESSION['contact_flash'] = $flash;
    return "/$lang/#contact";
}

/** Reads and clears the flash message for the contact form. */
function take_contact_flash(): array
{
    start_secure_session();
    $flash = $_SESSION['contact_flash'] ?? ['status' => null, 'errors' => [], 'old' => []];
    unset($_SESSION['contact_flash']);
    return $flash;
}
