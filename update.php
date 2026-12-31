<?php
/* Black Style · saytın repodan yenilənməsi.
   POST update.php  -> repo-nun main budağında yeni kod varsa, endirib qurur. GET -> yalnız vəziyyəti göstərir.
   Girişsiz işləyir, çünki heç bir parametr qəbul etmir: yalnız aşağıdakı repo-nun main budağını qurur, dəqiqədə ən çox bir dəfə.
   Toxunmur: data/*.json, data/private, data/backup, img/u, config.php, tesbehmen/ və siyahıda olmayan hər şey.
   Məhsul/mətn dəyişikliyi deploy/patches/*.json ilə gəlir, hər fayl bir dəfə tətbiq olunur (README). */
declare(strict_types=1);

const REPO = 'turanisgenderov1-stack/blackstyle.az';
const BRANCH = 'main';
/* yalnız bu fayllar yazılır */
const ALLOW = '~^(?:(?:index|admin|api|update)\.php|config\.sample\.php|\.htaccess|robots\.txt|sitemap\.xml|data/(?:private|backup)/\.htaccess|assets/[A-Za-z0-9._/-]+\.(?:css|js|woff2|svg)|img/(?!u/)[A-Za-z0-9._/-]+\.(?:jpe?g|png|webp|svg|ico))$~D';
const MUST = ['index.php', 'admin.php', 'api.php', 'update.php', 'assets/app.min.css', 'assets/app.min.js'];
const PRIV = __DIR__ . '/data/private';
const GUARD = "<?php http_response_code(404); exit; ?>\n";
const MIN_GAP = 60;
const KEEP = 5;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function out(int $code, array $b): void
{
    http_response_code($code);
    echo json_encode($b, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function put(string $file, string $data): void
{
    $dir = dirname($file);
    if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException('Qovluq yaranmadı: ' . basename($dir));
    }
    $tmp = $file . '.tmp' . bin2hex(random_bytes(4));
    if (@file_put_contents($tmp, $data) !== strlen($data) || !@rename($tmp, $file)) {
        @unlink($tmp);
        throw new RuntimeException('Fayl yazılmadı: ' . basename($file));
    }
    @chmod($file, 0644);
    if (substr($file, -4) === '.php' && function_exists('opcache_invalidate')) {
        @opcache_invalidate($file, true);
    }
}

function state(): array
{
    $f = PRIV . '/update.php';
    $j = is_file($f) ? json_decode(substr((string)file_get_contents($f), strlen(GUARD)), true) : [];
    if (!is_array($j)) {
        throw new RuntimeException('data/private/update.php oxunmadı');
    }
    return $j + ['sha' => '', 'at' => 0, 'try' => 0, 'err' => '', 'patches' => []];
}

function save_state(array $s): void
{
    put(PRIV . '/update.php', GUARD . json_encode($s, JSON_UNESCAPED_UNICODE));
}

function get(string $url, string $to = ''): string
{
    if (function_exists('curl_init')) {
        $c = curl_init($url);
        $h = $to !== '' ? fopen($to, 'wb') : null;
        curl_setopt_array($c, [CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 3, CURLOPT_CONNECTTIMEOUT => 15, CURLOPT_TIMEOUT => 120, CURLOPT_FAILONERROR => true, CURLOPT_USERAGENT => 'site-updater']);
        curl_setopt($c, $h ? CURLOPT_FILE : CURLOPT_RETURNTRANSFER, $h ?: true);
        $r = curl_exec($c);
        $e = curl_error($c);
        curl_close($c);
        if ($h) {
            fclose($h);
        }
        if ($r === false) {
            throw new RuntimeException('GitHub-a qoşulmadı: ' . $e);
        }
        return $h ? '' : (string)$r;
    }
    $ctx = stream_context_create(['http' => ['timeout' => 60, 'user_agent' => 'site-updater']]);
    $ok = $to !== '' ? @copy($url, $to, $ctx) : @file_get_contents($url, false, $ctx);
    if ($ok === false) {
        throw new RuntimeException('GitHub-a qoşulmadı');
    }
    return $to !== '' ? '' : (string)$ok;
}

function patch_data(array $p): void
{
    $new = [];
    if (isset($p['products'])) {
        $f = __DIR__ . '/data/products.json';
        $list = json_decode((string)@file_get_contents($f), true);
        if (!is_array($list)) {
            throw new RuntimeException('products.json oxunmadı');
        }
        $by = array_column($list, null, 'id');
        foreach ($p['products']['remove'] ?? [] as $id) {
            unset($by[$id]);
        }
        foreach ($p['products']['set'] ?? [] as $id => $v) {
            if (isset($by[$id])) {
                $by[$id] = array_merge($by[$id], $v, ['id' => (string)$id]);
            }
        }
        $add = [];
        foreach ($p['products']['add'] ?? [] as $v) {
            if (empty($v['id']) || isset($by[$v['id']])) {
                continue;
            }
            $add[$v['id']] = $v;
        }
        $all = array_merge(array_values($add), array_values($by));
        foreach ($all as $v) {
            if (empty($v['id']) || empty($v['az']) || !is_numeric($v['p'] ?? null)) {
                throw new RuntimeException('Məhsul dəyişikliyi səhvdir: ' . ($v['id'] ?? '?'));
            }
        }
        $new['products'] = $all;
    }
    if (isset($p['site'])) {
        $s = json_decode((string)@file_get_contents(__DIR__ . '/data/site.json'));
        if (!is_object($s) || !isset($s->t->az, $s->t->ru, $s->contact)) {
            throw new RuntimeException('site.json oxunmadı');
        }
        foreach ($p['site'] as $path => $v) {
            $ref = &$s;
            foreach (explode('.', (string)$path) as $k) {
                if (is_object($ref) && isset($ref->$k)) {
                    $ref = &$ref->$k;
                } elseif (is_array($ref) && isset($ref[$k])) {
                    $ref = &$ref[$k];
                } else {
                    throw new RuntimeException('site.json-da belə sahə yoxdur: ' . $path);
                }
            }
            $ref = json_decode((string)json_encode($v));
            unset($ref);
        }
        $new['site'] = $s;
    }
    foreach ($new as $kind => $d) {
        $f = __DIR__ . '/data/' . $kind . '.json';
        put(__DIR__ . '/data/backup/' . $kind . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(2)) . '.json', (string)file_get_contents($f));
        put($f, (string)json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
    }
}

/* əvvəlki kodun surəti: data/private/code-*.zip */
function backup_code(array $files, string $sha): void
{
    $old = array_filter($files, fn($n) => is_file(__DIR__ . '/' . $n));
    if (!$old) {
        return;
    }
    $f = PRIV . '/code-' . date('Ymd-His') . '-' . substr($sha ?: 'ilk', 0, 7) . '.zip';
    $z = new ZipArchive();
    if ($z->open($f, ZipArchive::CREATE) !== true) {
        throw new RuntimeException('Ehtiyat nüsxə yaranmadı');
    }
    foreach ($old as $n) {
        $z->addFile(__DIR__ . '/' . $n, $n);
    }
    if (!$z->close()) {
        throw new RuntimeException('Ehtiyat nüsxə yaranmadı');
    }
    $all = glob(PRIV . '/code-*.zip') ?: [];
    sort($all);
    foreach (array_slice($all, 0, max(0, count($all) - KEEP)) as $o) {
        @unlink($o);
    }
}

function install(string $sha, array &$s): int
{
    $tmp = PRIV . '/dl-' . bin2hex(random_bytes(6)) . '.zip';
    try {
        get('https://codeload.github.com/' . REPO . '/zip/' . $sha, $tmp);
        $z = new ZipArchive();
        if ($z->open($tmp) !== true) {
            throw new RuntimeException('Endirilən fayl açılmadı');
        }
        $names = $patches = [];
        for ($i = 0; $i < $z->numFiles; $i++) {
            $full = (string)$z->getNameIndex($i);
            $n = substr($full, (int)strpos($full, '/') + 1);
            if (strpos($n, '..') !== false) {
                continue;
            }
            if (preg_match(ALLOW, $n)) {
                $names[$n] = $i;
            } elseif (preg_match('~^deploy/patches/([0-9A-Za-z_-]+)\.json$~D', $n, $m)) {
                $patches[$m[1]] = $i;
            }
        }
        foreach (MUST as $n) {
            if (!isset($names[$n])) {
                throw new RuntimeException('Repo-da ' . $n . ' yoxdur, heç nə dəyişmədi');
            }
        }
        $diff = [];
        foreach ($names as $n => $i) {
            $d = $z->getFromIndex($i);
            if ($d === false) {
                throw new RuntimeException('Arxiv zədəlidir: ' . $n);
            }
            if (substr($n, -4) === '.php') {
                try {
                    token_get_all($d, TOKEN_PARSE);
                } catch (ParseError $e) {
                    throw new RuntimeException('Kodda səhv var, heç nə dəyişmədi: ' . $n);
                }
            }
            $f = __DIR__ . '/' . $n;
            if (!is_file($f) || filesize($f) !== strlen($d) || md5_file($f) !== md5($d)) {
                $diff[$n] = $i;
            }
        }
        backup_code(array_keys($diff), $s['sha']);
        /* əvvəl şəkil və dizayn, sonra PHP: yarımçıq qalsa, sayt köhnə kodla işləyir */
        uksort($diff, fn($a, $b) => [substr($a, -4) === '.php', $a] <=> [substr($b, -4) === '.php', $b]);
        foreach ($diff as $n => $i) {
            put(__DIR__ . '/' . $n, (string)$z->getFromIndex($i));
        }
        ksort($patches, SORT_STRING);
        foreach ($patches as $id => $i) {
            $id = (string)$id;
            if (in_array($id, $s['patches'], true)) {
                continue;
            }
            $p = json_decode((string)$z->getFromIndex($i), true);
            if (!is_array($p)) {
                throw new RuntimeException('Dəyişiklik faylı səhvdir: ' . $id);
            }
            patch_data($p);
            $s['patches'][] = $id;
            save_state($s);
        }
        $z->close();
        return count($diff);
    } finally {
        @unlink($tmp);
    }
}

try {
    $s = state();
    $pub = fn(array $s) => ['sha' => substr($s['sha'], 0, 7), 'at' => $s['at'], 'error' => $s['err']];
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        out(200, ['ok' => true] + $pub($s));
    }
    if (!class_exists('ZipArchive')) {
        out(500, ['error' => 'Serverdə PHP "zip" əlavəsi yoxdur']);
    }
    ignore_user_abort(true);
    @set_time_limit(180);
    if (!is_dir(PRIV)) {
        @mkdir(PRIV, 0755, true);
    }
    if (!is_file(PRIV . '/.htaccess')) {
        put(PRIV . '/.htaccess', "<IfModule mod_authz_core.c>\n  Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n  Deny from all\n</IfModule>\n");
    }
    $lock = @fopen(PRIV . '/update.lock.php', 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
        out(429, ['error' => 'Yenilənmə artıq gedir, bir dəqiqə gözlə']);
    }
    $s = state();
    if (time() - $s['try'] < MIN_GAP) {
        out(429, ['error' => 'Bir dəqiqə gözlə və yenidən bas']);
    }
    $s['try'] = time();
    save_state($s);
    $refs = get('https://github.com/' . REPO . '.git/info/refs?service=git-upload-pack');
    if (!preg_match('~([0-9a-f]{40}) refs/heads/' . preg_quote(BRANCH, '~') . '\n~', $refs, $m)) {
        throw new RuntimeException('Repo-nun son versiyası tapılmadı');
    }
    $n = 0;
    $new = $m[1] !== $s['sha'];
    if ($new) {
        $n = install($m[1], $s);
        $s['sha'] = $m[1];
        $s['at'] = time();
    }
    $s['err'] = '';
    save_state($s);
    out(200, ['ok' => true, 'updated' => $new, 'files' => $n] + $pub($s));
} catch (Throwable $e) {
    $msg = $e instanceof RuntimeException ? $e->getMessage() : 'Yenilənmə alınmadı';
    if (isset($s) && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $s['err'] = $msg;
        try {
            save_state($s);
        } catch (Throwable $x) {
        }
    }
    out(500, ['error' => $msg]);
}
