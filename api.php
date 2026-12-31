<?php
/* Black Style · admin API (PHP hostinq). GitHub tokeni lazım deyil.
   Məhsullar: data/products.json · Saytın bütün mətnləri, daşlar, bürclər, əlaqə, SEO: data/site.json
   Hər yazışdan əvvəl köhnə surət data/backup/-a düşür (hər növdən son 40 ədəd). */
declare(strict_types=1);
require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

session_name('bsadm_' . substr(md5(__DIR__), 0, 8));
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

const DATA_DIR = __DIR__ . '/data';
const BACKUP_DIR = __DIR__ . '/data/backup';
const FILES = ['products' => DATA_DIR . '/products.json', 'site' => DATA_DIR . '/site.json'];
const UPLOAD_ROOT = __DIR__ . '/img/u';
/* yükləmə növü => img/u altındakı qovluq */
const UPLOAD_DIRS = ['m' => '', 'full' => 'full', 'st' => 'st', 'lib' => 'lib'];
const MAX_IMAGE_BYTES = 6 * 1024 * 1024;
const KEEP_BACKUPS = 40;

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

if ($action === 'status') {
    out(200, ['ok' => authed(), 'csrf' => authed() ? $_SESSION['csrf'] : null]);
}

if ($action === 'login' && $method === 'POST') {
    $pw = (string)(input()['password'] ?? '');
    if (ADMIN_PASSWORD_HASH === '' || !password_verify($pw, ADMIN_PASSWORD_HASH)) {
        sleep(2);
        out(401, ['error' => 'Parol səhvdir']);
    }
    session_regenerate_id(true);
    $_SESSION['ok'] = true;
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
    out(200, ['ok' => true, 'csrf' => $_SESSION['csrf']]);
}

if ($action === 'logout' && $method === 'POST') {
    $_SESSION = [];
    session_destroy();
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
