<?php
/* Black Style · admin API (PHP hostinq). GitHub tokeni lazım deyil.
   Məhsullar: data/products.json · Saytın bütün mətnləri, daşlar, bürclər, əlaqə, SEO: data/site.json
   Hər yazışdan əvvəl köhnə surət data/backup/-a düşür (hər növdən son 40 ədəd). */
declare(strict_types=1);
require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

const DATA_DIR = __DIR__ . '/data';
const BACKUP_DIR = __DIR__ . '/data/backup';
const FILES = ['products' => DATA_DIR . '/products.json', 'site' => DATA_DIR . '/site.json'];
const UPLOAD_ROOT = __DIR__ . '/img/u';
/* yükləmə növü => img/u altındakı qovluq */
const UPLOAD_DIRS = ['m' => '', 'full' => 'full', 'st' => 'st', 'lib' => 'lib'];
const MAX_IMAGE_BYTES = 6 * 1024 * 1024;
const KEEP_BACKUPS = 40;
/* Sifarişlər və giriş cəhdləri: brauzerdən açılmır (.htaccess + fayl PHP kimi başlayır və dərhal dayanır) */
const PRIVATE_DIR = DATA_DIR . '/private';
const PRIVATE_GUARD = "<?php http_response_code(404); exit; ?>\n";
const REMEMBER_DAYS = 30;
const TRASH_DAYS = 30;
const MAX_ORDERS = 5000;
const ORDER_STATUS = ['new', 'ok', 'sent', 'done', 'no'];
const ORDER_SOURCE = ['site', 'wa', 'ig', 'tel', 'other'];

function out(int $code, array $body): void
{
    http_response_code($code);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function input(): array
{
    $raw = file_get_contents('php://input') ?: '';
    $j = json_decode($raw, true);
    return is_array($j) ? $j : [];
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

/* Sessiya yalnız admin əməliyyatlarında açılır, saytın ziyarətçisinə kuki yazılmır */
function start_session(): void
{
    session_name('bsadm_' . substr(md5(__DIR__), 0, 8));
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => is_https(), 'httponly' => true, 'samesite' => 'Strict']);
    session_start();
    if (empty($_SESSION['ok']) && remember_valid((string)($_COOKIE[remember_name()] ?? ''))) {
        open_session();
    }
}

function open_session(): void
{
    session_regenerate_id(true);
    $_SESSION['ok'] = true;
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

/* "Məni xatırla": imzalı kuki. Açar parol hash-idir, parol dəyişəndə bütün cihazlarda giriş bağlanır. */
function remember_name(): string
{
    return 'bsrem_' . substr(md5(__DIR__), 0, 8);
}

function remember_sign(string $body): string
{
    return hash_hmac('sha256', 'bs-remember|' . $body, ADMIN_PASSWORD_HASH);
}

function remember_valid(string $c): bool
{
    if (ADMIN_PASSWORD_HASH === '' || !preg_match('/^(\d{10})\.([0-9a-f]{16})\.([0-9a-f]{64})$/', $c, $m)) {
        return false;
    }
    return (int)$m[1] > time() && hash_equals(remember_sign($m[1] . '.' . $m[2]), $m[3]);
}

function remember_set(bool $on): void
{
    $exp = $on ? time() + REMEMBER_DAYS * 86400 : time() - 86400;
    $body = $exp . '.' . bin2hex(random_bytes(8));
    setcookie(remember_name(), $on ? $body . '.' . remember_sign($body) : '', ['expires' => $exp, 'path' => '/', 'secure' => is_https(), 'httponly' => true, 'samesite' => 'Strict']);
}

function authed(): bool
{
    return !empty($_SESSION['ok']);
}

function require_auth(): void
{
    if (!authed()) {
        out(401, ['error' => 'Giriş tələb olunur']);
    }
    $sent = $_SERVER['HTTP_X_CSRF'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        out(403, ['error' => 'Sessiya köhnəlib, yenidən daxil ol']);
    }
}

function write_atomic(string $file, string $data): void
{
    $tmp = $file . '.tmp' . bin2hex(random_bytes(4));
    if (file_put_contents($tmp, $data, LOCK_EX) === false || !rename($tmp, $file)) {
        @unlink($tmp);
        out(500, ['error' => 'Fayl yazılmadı. Qovluq icazələrini yoxla (data/ və img/u/ yazıla bilən olmalıdır).']);
    }
}

function backup(string $kind): void
{
    $file = FILES[$kind];
    if (!is_file($file)) {
        return;
    }
    if (!is_dir(BACKUP_DIR)) {
        @mkdir(BACKUP_DIR, 0755, true);
    }
    @copy($file, BACKUP_DIR . '/' . $kind . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(2)) . '.json');
    $old = glob(BACKUP_DIR . '/' . $kind . '-*.json') ?: [];
    sort($old);
    foreach (array_slice($old, 0, max(0, count($old) - KEEP_BACKUPS)) as $f) {
        @unlink($f);
    }
}

function save_json(string $kind, $data): void
{
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    if ($json === false) {
        out(400, ['error' => 'Məlumat JSON-a çevrilmədi']);
    }
    backup($kind);
    write_atomic(FILES[$kind], $json);
}

/* ---- Qapalı fayllar (sifarişlər, cəhd sayğacı) ---- */
/* $f məlumatı alır, dəyişmiş massivi qaytarır; null qaytarsa heç nə yazılmır. Eyni vaxtda gələn yazılar növbəyə düşür. */
function with_private(string $name, callable $f): void
{
    if (!is_dir(PRIVATE_DIR) && !@mkdir(PRIVATE_DIR, 0755, true) && !is_dir(PRIVATE_DIR)) {
        out(500, ['error' => 'data/ qovluğu yazıla bilən deyil']);
    }
    if (!is_file(PRIVATE_DIR . '/.htaccess')) {
        @file_put_contents(PRIVATE_DIR . '/.htaccess', "<IfModule mod_authz_core.c>\n  Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n  Deny from all\n</IfModule>\n");
    }
    $lock = @fopen(PRIVATE_DIR . '/' . $name . '.lock.php', 'c');
    if (!$lock || !flock($lock, LOCK_EX)) {
        out(500, ['error' => 'data/private/ qovluğu yazıla bilən deyil']);
    }
    $file = PRIVATE_DIR . '/' . $name . '.php';
    $data = [];
    if (is_file($file)) {
        $data = json_decode(substr((string)file_get_contents($file), strlen(PRIVATE_GUARD)), true);
        if (!is_array($data) && $name === 'rate') {
            $data = [];
        }
        if (!is_array($data)) {
            /* zədəli faylın üstünə yazmırıq ki, sifarişlər itməsin */
            out(500, ['error' => 'data/private/' . $name . '.php oxunmadı']);
        }
    }
    $new = $f($data);
    if (is_array($new)) {
        write_atomic($file, PRIVATE_GUARD . json_encode($new, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
    flock($lock, LOCK_UN);
    fclose($lock);
}

function ip_in(string $ip, string $cidr): bool
{
    [$net, $bits] = explode('/', $cidr);
    $a = @inet_pton($ip);
    $b = @inet_pton($net);
    if ($a === false || $b === false || strlen($a) !== strlen($b)) {
        return false;
    }
    $bits = (int)$bits;
    $n = intdiv($bits, 8);
    if (substr($a, 0, $n) !== substr($b, 0, $n)) {
        return false;
    }
    $r = $bits % 8;
    return $r === 0 || (ord($a[$n]) >> (8 - $r)) === (ord($b[$n]) >> (8 - $r));
}

/* Domen Cloudflare arxasındadırsa, əsl ziyarətçi IP-si başlıqdadır; başlığa yalnız Cloudflare-dən gələndə inanırıq */
function client_key(): string
{
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
    $cf = (string)($_SERVER['HTTP_CF_CONNECTING_IP'] ?? '');
    if ($cf !== '' && filter_var($cf, FILTER_VALIDATE_IP)) {
        foreach (['173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18', '108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17', '162.158.0.0/15', '104.16.0.0/13', '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22', '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32', '2a06:98c0::/29', '2c0f:f248::/32'] as $r) {
            if (ip_in($ip, $r)) {
                $ip = $cf;
                break;
            }
        }
    }
    return substr(hash_hmac('sha256', $ip, ADMIN_PASSWORD_HASH), 0, 20);
}

/* $sec saniyədə ən çox $max dəfə. $add=false yalnız yoxlayır. */
function rate_ok(string $what, int $max, int $sec, bool $add): bool
{
    $ok = true;
    with_private('rate', function (array $d) use ($what, $max, $sec, $add, &$ok) {
        $now = time();
        foreach ($d as $k => $l) {
            $d[$k] = array_values(array_filter($l, fn($t) => $t > $now - 3600));
            if (!$d[$k]) {
                unset($d[$k]);
            }
        }
        $k = $what . ':' . client_key();
        $ok = count(array_filter($d[$k] ?? [], fn($t) => $t > $now - $sec)) < $max;
        if (!$add || !$ok) {
            return null;
        }
        $d[$k][] = $now;
        return $d;
    });
    return $ok;
}

function rate_clear(string $what): void
{
    with_private('rate', function (array $d) use ($what) {
        unset($d[$what . ':' . client_key()]);
        return $d;
    });
}

/* mətn: idarəedici simvollar silinir, uzunluq məhdudlaşdırılır */
function cut($v, int $n): string
{
    $s = is_scalar($v) ? (string)$v : '';
    $s = (string)preg_replace('/[^\P{C}\n]+/u', ' ', $s);
    preg_match('/^.{0,' . $n . '}/us', trim($s), $m);
    return $m[0] ?? '';
}

function new_code(array $taken): string
{
    $abc = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
    do {
        $c = '';
        for ($i = 0; $i < 5; $i++) {
            $c .= $abc[random_int(0, strlen($abc) - 1)];
        }
    } while (isset($taken[$c]));
    return $c;
}

function is_list_array($a): bool
{
    return is_array($a) && array_values($a) === $a;
}

function validate_products($list): void
{
    if (!is_list_array($list)) {
        out(400, ['error' => 'Məlumat səhvdir']);
    }
    $ids = [];
    foreach ($list as $p) {
        if (!is_array($p) || empty($p['id']) || empty($p['az'])) {
            out(400, ['error' => 'Hər məhsulun id və adı olmalıdır']);
        }
        if (isset($ids[$p['id']])) {
            out(400, ['error' => 'Eyni id iki dəfədir: ' . $p['id']]);
        }
        $ids[$p['id']] = true;
        if (!isset($p['p']) || !is_numeric($p['p'])) {
            out(400, ['error' => 'Qiymət rəqəm olmalıdır: ' . $p['az']]);
        }
    }
}

function validate_site($s): void
{
    if (!is_array($s) || !isset($s['t']['az'], $s['t']['ru'], $s['contact']) || !is_array($s['t']['az']) || !is_array($s['t']['ru'])) {
        out(400, ['error' => 'Sayt məlumatı natamamdır']);
    }
    if (!isset($s['stones']) || !is_array($s['stones']) || !isset($s['zodiac']) || !is_list_array($s['zodiac'])) {
        out(400, ['error' => 'Daş və ya bürc siyahısı səhvdir']);
    }
    foreach ($s['stones'] as $k => $st) {
        if (!preg_match('/^[a-z0-9-]{1,40}$/', (string)$k) || !isset($st['az']['name'], $st['ru']['name'])) {
            out(400, ['error' => 'Daş məlumatı səhvdir: ' . $k]);
        }
    }
    if (!preg_match('/^\d{9,15}$/', preg_replace('/\D/', '', (string)($s['contact']['wa'] ?? '')))) {
        out(400, ['error' => 'WhatsApp nömrəsi 994 ilə başlayan rəqəmlər olmalıdır (məs: 994553944114)']);
    }
}

/* boş daş siyahısı JSON-da [] yox, {} kimi saxlanılsın */
function site_for_json(array $s)
{
    if ($s['stones'] === []) {
        $s['stones'] = new stdClass();
    }
    return $s;
}

$action = $_GET['a'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

/* ---- Saytdan gələn sifariş (girişsiz) ---- */
if ($action === 'order') {
    if ($method !== 'POST') {
        out(405, ['error' => 'POST lazımdır']);
    }
    $origin = (string)($_SERVER['HTTP_ORIGIN'] ?? '');
    $host = preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? ''));
    if ($origin !== '' && strcasecmp((string)parse_url($origin, PHP_URL_HOST), $host) !== 0) {
        out(403, ['error' => 'Yalnız saytdan']);
    }
    if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 16384) {
        out(413, ['error' => 'Çox uzundur']);
    }
    $in = input();
    /* gizli sahəni yalnız robotlar doldurur */
    if (($in['web'] ?? '') !== '') {
        out(200, ['ok' => true]);
    }
    $kind = ($in['kind'] ?? '') === 'custom' ? 'custom' : 'cart';
    $o = ['at' => time(), 'kind' => $kind, 'src' => 'site', 'st' => 'new', 'lang' => ($in['lang'] ?? '') === 'ru' ? 'ru' : 'az',
        'name' => cut($in['name'] ?? '', 80), 'phone' => cut($in['phone'] ?? '', 40), 'addr' => cut($in['addr'] ?? '', 200), 'note' => cut($in['note'] ?? '', 500),
        'pay' => $kind === 'custom' ? '' : (($in['pay'] ?? '') === 'card' ? 'card' : 'cash'), 'what' => '', 'sum' => 0];
    if ($kind === 'cart') {
        if ($o['name'] === '' || !preg_match('/\d(?:\D*\d){6}/', $o['phone'])) {
            out(400, ['error' => 'Ad və telefon lazımdır']);
        }
        /* ad və qiymət brauzerdən yox, serverdəki siyahıdan götürülür */
        $P = [];
        foreach (json_decode((string)@file_get_contents(FILES['products']), true) ?: [] as $p) {
            if (($p['active'] ?? true) !== false) {
                $P[$p['id']] = $p;
            }
        }
        $lines = [];
        foreach (array_slice(is_array($in['items'] ?? null) ? $in['items'] : [], 0, 40) as $i) {
            $id = is_array($i) && is_string($i['id'] ?? null) ? $i['id'] : '';
            $q = is_array($i) ? min(99, (int)($i['q'] ?? 0)) : 0;
            if ($q < 1 || !isset($P[$id])) {
                continue;
            }
            $lines[] = $P[$id]['az'] . ' × ' . $q;
            $o['sum'] += $P[$id]['p'] * $q;
        }
        if (!$lines) {
            out(400, ['error' => 'Səbət boşdur']);
        }
        $o['what'] = implode("\n", $lines);
    } else {
        $eng = cut($in['eng'] ?? '', 80);
        $idea = cut($in['idea'] ?? '', 500);
        if ($eng === '' && $idea === '') {
            out(400, ['error' => 'Boşdur']);
        }
        $o['what'] = trim('Özəl sifariş' . ($eng !== '' ? "\nQravirovka: " . $eng : '') . ($idea !== '' ? "\nDizayn: " . $idea : ''));
    }
    if (!rate_ok('order', 6, 600, true)) {
        out(429, ['error' => 'Çox tez-tez göndərilir']);
    }
    with_private('orders', function (array $d) use ($o, $in) {
        if (count($d) >= MAX_ORDERS) {
            out(507, ['error' => 'Siyahı doludur']);
        }
        /* eyni sifariş təkrar göndərilibsə (WhatsApp açılmayıb, bir də basıb), ikinci sətir yaranmır, kodu yenilənir */
        foreach ($d as $k => $x) {
            if ($x['st'] === 'new' && empty($x['del']) && $x['at'] > time() - 1800 && $x['src'] === 'site' && $x['what'] === $o['what'] && $x['phone'] === $o['phone'] && $x['name'] === $o['name']) {
                unset($d[$k]);
            }
        }
        $code = (string)(is_string($in['code'] ?? null) ? $in['code'] : '');
        if (!preg_match('/^[A-HJ-KMNP-Z2-9]{5}$/', $code) || isset($d[$code])) {
            $code = new_code($d);
        }
        $d[$code] = $o;
        return $d;
    });
    out(200, ['ok' => true]);
}

start_session();

if ($action === 'status') {
    out(200, ['ok' => authed(), 'csrf' => authed() ? $_SESSION['csrf'] : null]);
}

if ($action === 'login' && $method === 'POST') {
    $in = input();
    $pw = is_string($in['password'] ?? null) ? $in['password'] : '';
    /* cəhd yoxlamadan əvvəl yazılır ki, eyni anda göndərilən cəhdlər də sayılsın */
    if (!rate_ok('login', 8, 900, true)) {
        out(429, ['error' => 'Çox səhv cəhd oldu. 15 dəqiqədən sonra yenidən yoxla.']);
    }
    if (ADMIN_PASSWORD_HASH === '' || !password_verify($pw, ADMIN_PASSWORD_HASH)) {
        sleep(1);
        out(401, ['error' => 'Parol səhvdir']);
    }
    rate_clear('login');
    open_session();
    remember_set(!empty($in['remember']));
    out(200, ['ok' => true, 'csrf' => $_SESSION['csrf']]);
}

if ($action === 'logout' && $method === 'POST') {
    $_SESSION = [];
    session_destroy();
    remember_set(false);
    out(200, ['ok' => true]);
}

/* ---- Sifarişlər (yalnız admin) ---- */
if ($action === 'orders') {
    require_auth();
    $res = [];
    with_private('orders', function (array $d) use (&$res) {
        $old = time() - TRASH_DAYS * 86400;
        $keep = array_filter($d, fn($o) => empty($o['del']) || $o['del'] > $old);
        foreach ($keep as $code => $o) {
            $res[] = ['code' => (string)$code] + $o;
        }
        return count($keep) !== count($d) ? $keep : null;
    });
    usort($res, fn($a, $b) => $b['at'] <=> $a['at']);
    out(200, ['ok' => true, 'items' => $res]);
}

if ($action === 'order_save' && $method === 'POST') {
    require_auth();
    $in = input();
    $code = is_string($in['code'] ?? null) ? $in['code'] : '';
    $set = [];
    foreach (['name' => 80, 'phone' => 40, 'addr' => 200, 'note' => 500, 'what' => 2000, 'memo' => 1000] as $k => $n) {
        if (array_key_exists($k, $in)) {
            $set[$k] = cut($in[$k], $n);
        }
    }
    if (array_key_exists('sum', $in)) {
        if (!is_numeric($in['sum']) || $in['sum'] < 0 || $in['sum'] > 1000000) {
            out(400, ['error' => 'Məbləği rəqəmlə yaz']);
        }
        $set['sum'] = round((float)$in['sum'], 2);
    }
    foreach (['st' => ORDER_STATUS, 'src' => ORDER_SOURCE, 'pay' => ['', 'cash', 'card']] as $k => $l) {
        if (array_key_exists($k, $in)) {
            if (!in_array($in[$k], $l, true)) {
                out(400, ['error' => 'Səhv dəyər: ' . $k]);
            }
            $set[$k] = $in[$k];
        }
    }
    if (array_key_exists('next', $in)) {
        if ($in['next'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$in['next'])) {
            out(400, ['error' => 'Tarix səhvdir']);
        }
        $set['next'] = (string)$in['next'];
    }
    with_private('orders', function (array $d) use (&$code, $set) {
        if ($code === '') {
            if (($set['name'] ?? '') === '') {
                out(400, ['error' => 'Müştərinin adını yaz']);
            }
            $code = new_code($d);
            $d[$code] = $set + ['at' => time(), 'kind' => 'manual', 'src' => 'wa', 'st' => 'new', 'lang' => 'az', 'name' => '', 'phone' => '', 'addr' => '', 'note' => '', 'pay' => '', 'what' => '', 'sum' => 0];
        } elseif (isset($d[$code])) {
            $d[$code] = array_merge($d[$code], $set);
        } else {
            out(404, ['error' => 'Sifariş tapılmadı']);
        }
        return $d;
    });
    out(200, ['ok' => true, 'code' => $code]);
}

/* op: trash = səbətə at, back = bərpa et, purge = birdəfəlik sil (yalnız səbətdən) */
if ($action === 'order_move' && $method === 'POST') {
    require_auth();
    $in = input();
    $code = is_string($in['code'] ?? null) ? $in['code'] : '';
    $op = $in['op'] ?? '';
    with_private('orders', function (array $d) use ($code, $op) {
        if (!isset($d[$code])) {
            out(404, ['error' => 'Sifariş tapılmadı']);
        }
        if ($op === 'trash') {
            $d[$code]['del'] = time();
        } elseif ($op === 'back') {
            unset($d[$code]['del']);
        } elseif ($op === 'purge' && !empty($d[$code]['del'])) {
            unset($d[$code]);
        } else {
            out(400, ['error' => 'Naməlum əməliyyat']);
        }
        return $d;
    });
    out(200, ['ok' => true]);
}

/* məhsullar və/və ya sayt məlumatı */
if ($action === 'save' && $method === 'POST') {
    require_auth();
    $in = input();
    $hasP = array_key_exists('products', $in);
    $hasS = array_key_exists('site', $in);
    if (!$hasP && !$hasS) {
        out(400, ['error' => 'Göndəriləcək məlumat yoxdur']);
    }
    if ($hasP) {
        validate_products($in['products']);
    }
    if ($hasS) {
        validate_site($in['site']);
    }
    if ($hasP) {
        save_json('products', $in['products']);
    }
    if ($hasS) {
        save_json('site', site_for_json($in['site']));
    }
    out(200, ['ok' => true]);
}

if ($action === 'upload' && $method === 'POST') {
    require_auth();
    $in = input();
    $data = (string)($in['image'] ?? '');
    $kind = (string)($in['kind'] ?? 'm');
    if (!array_key_exists($kind, UPLOAD_DIRS)) {
        out(400, ['error' => 'Naməlum şəkil növü']);
    }
    $id = preg_replace('/[^a-z0-9-]/', '', strtolower((string)($in['id'] ?? ''))) ?: 'sekil';
    if (!preg_match('#^data:image/jpeg;base64,#', $data)) {
        out(400, ['error' => 'Şəkil JPEG olmalıdır']);
    }
    $bin = base64_decode(substr($data, strpos($data, ',') + 1), true);
    if ($bin === false || strlen($bin) > MAX_IMAGE_BYTES) {
        out(400, ['error' => 'Şəkil çox böyükdür və ya zədəlidir']);
    }
    $info = @getimagesizefromstring($bin);
    if (!$info || $info[2] !== IMAGETYPE_JPEG) {
        out(400, ['error' => 'Şəkil oxunmadı']);
    }
    $sub = UPLOAD_DIRS[$kind];
    $dir = UPLOAD_ROOT . ($sub === '' ? '' : '/' . $sub);
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
        out(500, ['error' => 'img/u/ qovluğu yazıla bilən deyil']);
    }
    $name = substr($id, 0, 60) . '-' . base_convert((string)time(), 10, 36) . bin2hex(random_bytes(2)) . '.jpg';
    write_atomic($dir . '/' . $name, $bin);
    out(200, ['ok' => true, 'path' => 'img/u/' . ($sub === '' ? '' : $sub . '/') . $name, 'w' => $info[0], 'h' => $info[1]]);
}

/* yüklənmiş şəkillər (kitabxana) */
if ($action === 'media') {
    require_auth();
    $items = [];
    foreach (UPLOAD_DIRS as $kind => $sub) {
        $dir = UPLOAD_ROOT . ($sub === '' ? '' : '/' . $sub);
        foreach (glob($dir . '/*.jpg') ?: [] as $f) {
            $items[] = ['path' => 'img/u/' . ($sub === '' ? '' : $sub . '/') . basename($f), 'kind' => $kind, 'size' => filesize($f), 't' => filemtime($f)];
        }
    }
    usort($items, fn($a, $b) => $b['t'] <=> $a['t']);
    out(200, ['ok' => true, 'items' => $items]);
}

if ($action === 'media_del' && $method === 'POST') {
    require_auth();
    $path = (string)(input()['path'] ?? '');
    if (!preg_match('#^img/u/((full|st|lib)/)?[a-z0-9-]+\.jpg$#', $path)) {
        out(400, ['error' => 'Bu şəkil silinə bilməz']);
    }
    $f = __DIR__ . '/' . $path;
    if (is_file($f)) {
        @unlink($f);
    }
    out(200, ['ok' => true]);
}

if ($action === 'backups') {
    require_auth();
    $items = [];
    foreach (glob(BACKUP_DIR . '/*.json') ?: [] as $f) {
        $b = basename($f);
        if (preg_match('/^(products|site)-(\d{8})-(\d{6})/', $b, $m)) {
            $items[] = ['name' => $b, 'kind' => $m[1], 'date' => $m[2] . $m[3], 'size' => filesize($f)];
        }
    }
    usort($items, fn($a, $b) => strcmp($b['date'], $a['date']));
    out(200, ['ok' => true, 'items' => $items]);
}

if ($action === 'restore' && $method === 'POST') {
    require_auth();
    $name = (string)(input()['name'] ?? '');
    if (!preg_match('/^(products|site)-\d{8}-\d{6}(-[0-9a-f]{4})?\.json$/', $name, $m) || !is_file(BACKUP_DIR . '/' . $name)) {
        out(400, ['error' => 'Surət tapılmadı']);
    }
    $data = json_decode((string)file_get_contents(BACKUP_DIR . '/' . $name), true);
    if ($m[1] === 'products') {
        validate_products($data);
    } else {
        validate_site($data);
        $data = site_for_json($data);
    }
    save_json($m[1], $data);
    out(200, ['ok' => true, 'kind' => $m[1]]);
}

out(404, ['error' => 'Naməlum əməliyyat']);
