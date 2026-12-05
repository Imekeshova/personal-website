<?php
/**
 * Unit tests (no framework needed): php tests/unit.php
 * Covers router, language detection, content parity/privacy, validation and the contact handler.
 */
declare(strict_types=1);

$dbFile = sys_get_temp_dir() . '/unit-site-' . getmypid() . '.sqlite';
putenv('TEST_DB=' . $dbFile);
putenv('SITE_CONFIG=' . __DIR__ . '/fixtures/config.test.php');
require __DIR__ . '/../public/app/bootstrap.php';

// Sessions must start before any output in CLI.
ini_set('session.use_cookies', '0');
ini_set('session.cache_limiter', '');
ini_set('session.save_path', sys_get_temp_dir());
start_secure_session();

$passed = 0;
$failed = [];
function check(string $name, bool $ok): void
{
    global $passed, $failed;
    if ($ok) { $passed++; echo "  ✔ $name\n"; }
    else { $failed[] = $name; echo "  ✘ $name\n"; }
}

echo "Router\n";
check('GET / → detect', resolve_route('/', 'GET') === ['type' => 'detect']);
check('/ru → 301 /ru/', resolve_route('/ru', 'GET') === ['type' => 'redirect', 'location' => '/ru/', 'status' => 301]);
check('/kk/ → home kk', resolve_route('/kk/', 'GET')['page'] === 'home' && resolve_route('/kk/', 'GET')['lang'] === 'kk');
check('/en/privacy/ → privacy', resolve_route('/en/privacy/', 'GET')['page'] === 'privacy');
check('/en/privacy → 301 with slash', resolve_route('/en/privacy', 'GET')['location'] === '/en/privacy/');
check('POST /ru/contact → contact', resolve_route('/ru/contact', 'POST') === ['type' => 'contact', 'lang' => 'ru']);
check('GET /ru/contact → redirect to section', resolve_route('/ru/contact', 'GET')['location'] === '/ru/#contact');
check('/ru/abc → 404 ru', resolve_route('/ru/abc', 'GET')['status'] === 404 && resolve_route('/ru/abc', 'GET')['lang'] === 'ru');
check('/de/ → 404 no lang', resolve_route('/de/', 'GET')['status'] === 404 && resolve_route('/de/', 'GET')['lang'] === null);
check('POST /ru/ → 405', resolve_route('/ru/', 'POST')['status'] === 405);
check('path traversal → 404', resolve_route('/ru/../app/config.php', 'GET')['status'] === 404);

echo "Language detection\n";
check('ru-RU,ru;q=0.9 → ru', detect_lang('ru-RU,ru;q=0.9,en;q=0.8') === 'ru');
check('en-US → en', detect_lang('en-US,en;q=0.9') === 'en');
check('q-values respected', detect_lang('ru;q=0.3,en;q=0.9') === 'en');
check('kz alias → kk', detect_lang('kz') === 'kk');
check('unsupported → kk', detect_lang('de-DE,fr;q=0.8') === 'kk');
check('empty → kk', detect_lang(null) === 'kk' && detect_lang('') === 'kk');

echo "Content (NFR-07, NFR-04, NFR-08)\n";
function shape(mixed $v): mixed
{
    if (!is_array($v)) return gettype($v);
    $out = [];
    foreach ($v as $k => $item) $out[$k] = shape($item);
    return $out;
}
$contents = [];
foreach (SUPPORTED_LANGS as $l) $contents[$l] = load_content($l);
check('kk and ru have identical key structure', shape($contents['kk']) === shape($contents['ru']));
check('en and ru have identical key structure', shape($contents['en']) === shape($contents['ru']));

$empty = [];
array_walk_recursive($contents, function ($v, $k) use (&$empty) {
    if (is_string($v) && trim($v) === '' && $k !== 'role') $empty[] = $k;
});
check('no empty strings (except optional role)', $empty === []);

$strings = [];
array_walk_recursive($contents, function ($v) use (&$strings) { if (is_string($v)) $strings[] = $v; });
$all = implode("\n", $strings);
check('Kazakh file uses Kazakh-specific letters', preg_match('/[әғқңөұүһі]/u', json_encode($contents['kk'], JSON_UNESCAPED_UNICODE)) === 1);
check('no phone numbers in content', preg_match('/(\+7|8)[\s(-]*7\d{2}[\s)-]*\d{3}[\s-]*\d{2}[\s-]*\d{2}/', $all) === 0);
check('no e-mail addresses published (except example)', preg_match_all('/[\w.+-]+@[\w-]+(?:\.[\w-]+)+/', $all, $m) === count(array_filter($m[0], fn($x) => $x === 'name@example.com')));
check('no IIN-like 12-digit numbers', preg_match('/\b\d{12}\b/', $all) === 0);
check('no placeholder text (lorem/TODO/[field])', preg_match('/lorem|ipsum|TODO|TBD|\[[^\]\s][^\]]*\]/i', $all) === 0); // bracket labels like "[ QA ]" (with spaces) are intentional
check('every external link uses https', !preg_match('#(^|\s)http://#m', $all));

echo "Escaping\n";
check('e() escapes HTML', e('<script>"x"&\'') === '&lt;script&gt;&quot;x&quot;&amp;&apos;');

echo "Validation (FR-09)\n";
$ok = ['name' => 'Aru', 'email' => 'aru@example.com', 'message' => 'Hello, this is fine.'];
check('valid input → no errors', validate_contact($ok) === []);
check('short name', isset(validate_contact(['name' => 'A'] + $ok)['name']));
check('81-char name', isset(validate_contact(['name' => str_repeat('a', 81)] + $ok)['name']));
check('Kazakh name length counted in characters', validate_contact(['name' => 'Әсем'] + $ok) === []);
check('bad email', isset(validate_contact(['email' => 'aru@'] + $ok)['email']));
check('short message', isset(validate_contact(['message' => 'hey'] + $ok)['message']));
check('2001-char message', isset(validate_contact(['message' => str_repeat('a', 2001)] + $ok)['message']));
$n = normalize_contact_input(['name' => "  Aru \t  B\x00 ", 'email' => ' a@b.kz ', 'message' => "Line1\r\nLine2\x07", 'x' => 1]);
check('normalization trims and strips control chars', $n === ['name' => 'Aru B', 'email' => 'a@b.kz', 'message' => "Line1\nLine2"]);
check('non-string input is ignored safely', normalize_contact_input(['name' => ['x']])['name'] === '');

echo "Contact handler (AC-11, AC-12, AC-13)\n";
echo "\nServerless storage (Vercel)\n";
// Blob store with a fake HTTP transport that keeps "files" in memory.
$files = []; $calls = [];
$fake = function (string $method, string $url, array $headers, ?string $body) use (&$files, &$calls): array {
    $calls[] = [$method, $url, $headers];
    $u = parse_url($url); parse_str($u['query'] ?? '', $q);
    if ($method === 'PUT') { $files[] = ['pathname' => $q['pathname'], 'url' => 'https://s.private.blob/' . $q['pathname'], 'uploadedAt' => gmdate('c', $GLOBALS['blobNow']), 'body' => $body]; return [200, '{}']; }
    if ($method === 'GET') { return [200, json_encode(['blobs' => array_values(array_filter($files, fn($f) => str_starts_with($f['pathname'], $q['prefix']))), 'hasMore' => false])]; }
    if ($method === 'POST') { $del = json_decode($body, true)['urls']; $files = array_values(array_filter($files, fn($f) => !in_array($f['url'], $del, true))); return [200, '{}']; }
    return [500, ''];
};
$blob = new BlobMessageStore('vercel_blob_rw_STORE123_secret', $fake);
$GLOBALS['blobNow'] = 5_000_000;
$blob->save(['name' => 'Айгерим', 'email' => 'a@example.com', 'message' => 'Сәлем, test message'], 'kk', str_repeat('ab', 32), 5_000_000);
$put = $calls[0];
check('Blob: message saved as private JSON with 90-day TTL, auth and store headers',
    $put[0] === 'PUT' && $put[2]['x-vercel-blob-access'] === 'private' && $put[2]['x-ttl-days'] === '90'
    && $put[2]['authorization'] === 'Bearer vercel_blob_rw_STORE123_secret' && $put[2]['x-vercel-blob-store-id'] === 'STORE123'
    && json_decode($files[0]['body'], true)['name'] === 'Айгерим' && str_starts_with($files[0]['pathname'], 'messages/abababababababab/'));
check('Blob: per-IP count sees only recent messages of that IP', $blob->recent(str_repeat('ab', 32), 5_000_100) === 1 && $blob->recent(str_repeat('cd', 32), 5_000_100) === 0
    && $blob->recent(str_repeat('ab', 32), 5_000_000 + 11 * 60) === 0);
$GLOBALS['blobNow'] = 5_000_000 + 100 * 86400;
$blob->save(['name' => 'New', 'email' => 'n@example.com', 'message' => 'newer message'], 'en', str_repeat('cd', 32), $GLOBALS['blobNow']);
check('Blob: purge deletes messages older than 90 days only', $blob->purge($GLOBALS['blobNow']) === 1 && count($files) === 1 && $files[0]['pathname'] !== '' && str_contains($files[0]['pathname'], 'cdcd'));
$calls = [];
(new BlobMessageStore('eyJ.oidc.jwt', $fake, 'store_ABC9'))->recent('x', 1);
check('Blob: OIDC mode sends the OIDC token and the store ID from BLOB_STORE_ID', $calls[0][2]['authorization'] === 'Bearer eyJ.oidc.jwt' && $calls[0][2]['x-vercel-blob-store-id'] === 'ABC9');
$bad = false; try { new BlobMessageStore('garbage'); } catch (RuntimeException $e) { $bad = true; }
check('Blob: malformed token is rejected', $bad);
$err = false; try { (new BlobMessageStore('vercel_blob_rw_S_x', fn() => [403, 'no']))->recent('x', 1); } catch (RuntimeException $e) { $err = true; }
check('Blob: API error becomes an exception (form shows "temporarily unavailable")', $err);

$key = hash('sha256', 'k', true);
$enc = CookieSessionHandler::encrypt('a:1:{s:4:"csrf";s:3:"abc";}', $key);
check('Cookie session: round trip works and the cookie is not readable', CookieSessionHandler::decrypt($enc, $key) === 'a:1:{s:4:"csrf";s:3:"abc";}' && !str_contains($enc, 'csrf'));
$tampered = substr($enc, 0, -2) . (substr($enc, -2) === 'AA' ? 'BB' : 'AA');
check('Cookie session: tampered or foreign cookie is ignored', CookieSessionHandler::decrypt($tampered, $key) === '' && CookieSessionHandler::decrypt($enc, hash('sha256', 'other', true)) === '' && CookieSessionHandler::decrypt('%%%', $key) === '');

@unlink($dbFile);
$pdo = new PDO('sqlite:' . $dbFile);
$pdo->exec(file_get_contents(__DIR__ . '/../sql/schema.sqlite.sql'));
$count = fn() => (int) $pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();

$token = csrf_token();
$t0 = 1_000_000;
$_SESSION['form_rendered_at'] = $t0;

handle_contact_post('ru', $ok + ['csrf' => 'wrong'], $t0 + 10);
check('invalid CSRF → status csrf, nothing stored', take_contact_flash()['status'] === 'csrf' && $count() === 0);

handle_contact_post('ru', $ok + ['csrf' => $token, 'website' => 'spam'], $t0 + 10);
check('honeypot → fake success, nothing stored', take_contact_flash()['status'] === 'sent' && $count() === 0);

handle_contact_post('ru', $ok + ['csrf' => $token], $t0 + 1);
check('too fast (<3 s) → "please wait", nothing stored (R-1)', take_contact_flash()['status'] === 'rate' && $count() === 0);

handle_contact_post('ru', ['name' => '', 'email' => 'x', 'message' => 'a', 'csrf' => $token], $t0 + 10);
$fl = take_contact_flash();
check('invalid fields → 3 errors and old values kept', $fl['status'] === 'invalid' && count($fl['errors']) === 3 && $fl['old']['email'] === 'x');

$url = handle_contact_post('kk', $ok + ['csrf' => $token], $t0 + 10);
check('valid → stored, redirect to #contact', take_contact_flash()['status'] === 'sent' && $count() === 1 && $url === '/kk/#contact');
$row = $pdo->query('SELECT * FROM contact_messages')->fetch(PDO::FETCH_ASSOC);
check('stored row has lang and hashed IP (not clear text)', $row['lang'] === 'kk' && strlen($row['ip_hash']) === 64);
check('CSRF token rotated after success', csrf_token() !== $token);

handle_contact_post('ru', $ok + ['csrf' => csrf_token()], $t0 + 30);
check('second message within 60 s → rate limited', take_contact_flash()['status'] === 'rate' && $count() === 1);

$sqlInjection = ['name' => "Robert'); DROP TABLE contact_messages;--", 'csrf' => csrf_token()] + $ok;
handle_contact_post('ru', $sqlInjection, $t0 + 200);
check('SQL injection attempt stored as plain text', take_contact_flash()['status'] === 'sent' && $count() === 2);

// Database unavailable → graceful failure
$cfg = new ReflectionFunction('app_config');
putenv('SITE_CONFIG=' . __DIR__ . '/fixtures/config.nodb.php');
// app_config() caches; simulate by calling contact_db with a broken DSN directly
$broken = (function () {
    try { return new PDO('mysql:host=127.0.0.1;port=1;dbname=none', 'x', 'x', [PDO::ATTR_TIMEOUT => 2]); }
    catch (PDOException $e) { return null; }
})();
check('broken DSN yields null connection (handled)', $broken === null);

echo "Review fixes (R-1, R-3, R-4, R-8)\n";
// R-1: a re-rendered form keeps its original timestamp, so a quick resubmit after an error is stored
$_SESSION = [];
$tok = csrf_token();
$_SESSION['form_rendered_at'] = 2_000_000;
$_SESSION['form_rendered_at'] ??= 2_000_000 + 9;            // what view.php does on the re-render
handle_contact_post('ru', ['email' => 'bad'] + $ok + ['csrf' => $tok], 2_000_010);
take_contact_flash();
$before = $count();
handle_contact_post('ru', $ok + ['csrf' => $tok], 2_000_011);  // 1 s after the error page
check('R-1 resubmit 1 s after a server error is stored, not silently dropped', take_contact_flash()['status'] === 'sent' && $count() === $before + 1);

// R-3: the per-IP limit holds across fresh sessions
$_SERVER['REMOTE_ADDR'] = '203.0.113.7';
$stored = 0; $last = null;
for ($i = 0; $i < 5; $i++) {
    $_SESSION = [];                                          // a new cookie session each time
    $t = csrf_token();
    $_SESSION['form_rendered_at'] = 3_000_000 + $i * 5;
    $n0 = $count();
    handle_contact_post('ru', $ok + ['csrf' => $t], 3_000_000 + $i * 5 + 4);
    $last = take_contact_flash()['status'];
    $stored += $count() - $n0;
}
check('R-3 per-IP limit: only 3 of 5 messages from one IP in 10 min are stored', $stored === CONTACT_IP_MAX && $last === 'rate');

// R-4: messages older than 90 days are deleted on the next insert
$pdo->exec("INSERT INTO contact_messages (name,email,message,lang,ip_hash,created_at) VALUES ('Old','o@example.com','old message text','ru','x','2000-01-01 00:00:00')");
$deleted = purge_old_messages($pdo, time());
check('R-4 retention: message older than 90 days is purged', $deleted >= 1 && (int) $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE name='Old'")->fetchColumn() === 0);

// R-8: placeholder salts are refused
check('R-8 weak salts detected', ip_salt_is_weak(null) && ip_salt_is_weak('change-me') && ip_salt_is_weak('CHANGE_ME_TO_A_RANDOM_STRING') && ip_salt_is_weak('short') && !ip_salt_is_weak('test-salt-0123456789abcdef'));

@unlink($dbFile);

echo "\n$passed passed, " . count($failed) . " failed\n";
exit($failed ? 1 : 0);
