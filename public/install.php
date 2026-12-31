<?php

use App\Support\Installer;

/**
 * Sets up a fresh copy in the browser: open https://your-domain/install.php and fill in one form.
 * It answers only while there is no .env file, and deletes itself when it is done.
 * The top of this file has to run on any PHP version, to be able to say which one is needed.
 */
$root = dirname(__DIR__);
$lang = isset($_GET['lang']) && $_GET['lang'] === 'en' ? 'en' : 'bn';

$texts = [
    'bn' => [
        'title' => 'সাইট ইনস্টল', 'intro' => 'একটা ফর্ম পূরণ করলেই সাইট চালু। এক মিনিটের মতো লাগবে।', 'other' => 'English',
        'done_before' => 'সাইটটা আগেই ইনস্টল করা আছে', 'done_before_text' => 'নিরাপত্তার জন্য install.php ফাইলটা মুছে ফেলুন।',
        'needs' => 'আগে এগুলো ঠিক করুন', 'again' => 'ঠিক করে পেজটা আবার খুলুন।',
        'php' => 'PHP 8.4 বা নতুন লাগবে। এখন আছে: ', 'ext' => 'PHP এক্সটেনশন চালু করুন: ', 'write' => 'এই ফোল্ডারে লেখার অনুমতি দিন: ',
        'vendor' => 'vendor বা public/build ফোল্ডার নেই। GitHub-এর Releases থেকে mehmedit-install.zip নামান, ওটায় সব আছে। অথবা চালান: composer install, তারপর npm ci ও npm run build',
        'root' => 'সাইটটা ডোমেইনের মূল ঠিকানায় বসাতে হবে, সাবফোল্ডারে না।', 'https' => 'আগে হোস্টিং প্যানেলে SSL চালু করুন, তারপর https:// দিয়ে এই পেজটা খুলুন।',
        'exposed' => 'এই সার্ভার প্রজেক্টের ভেতরের ফাইল বাইরে দেখিয়ে দিচ্ছে (.htaccess কাজ করছে না)। ডোমেইনের Document Root বদলে প্রজেক্টের public ফোল্ডার দিন।',
        'database' => 'ডেটাবেস', 'database_text' => 'হোস্টিং প্যানেলে একটা খালি MySQL ডেটাবেস বানিয়ে তার তথ্য দিন।',
        'mysql' => 'MySQL (হোস্টিংয়ের জন্য)', 'sqlite' => 'SQLite (নিজের কম্পিউটারে দেখার জন্য)',
        'db_host' => 'হোস্ট', 'db_port' => 'পোর্ট', 'db_name' => 'ডেটাবেসের নাম', 'db_user' => 'ইউজার', 'db_password' => 'ডেটাবেসের পাসওয়ার্ড',
        'admin' => 'অ্যাডমিন অ্যাকাউন্ট', 'name' => 'নাম', 'email' => 'ইমেইল', 'password' => 'পাসওয়ার্ড', 'password_hint' => 'কমপক্ষে ১২ অক্ষর, অক্ষর ও সংখ্যা দুটোই', 'password_again' => 'পাসওয়ার্ড আবার',
        'admin_path' => 'অ্যাডমিন প্যানেলের ঠিকানা', 'admin_path_hint' => 'লিখে রাখুন। শুধু ছোট হাতের ইংরেজি অক্ষর, সংখ্যা আর হাইফেন।',
        'posts' => 'নমুনা ১৮টা ব্লগ পোস্টও যোগ করুন', 'posts_hint' => 'লেখাগুলো mehmedit.com-এ আছে। অন্য ডোমেইনে হুবহু রাখলে গুগল নকল ধরে।',
        'submit' => 'ইনস্টল করুন', 'wait' => 'ইনস্টল হচ্ছে, পেজ বন্ধ করবেন না…',
        'fix' => 'লাল ঘরগুলো ঠিক করে আবার চাপুন।',
        'e_required' => 'এটা দিতে হবে', 'e_email' => 'ইমেইল ঠিক নেই', 'e_password' => '১২ থেকে ৭২ অক্ষর, অক্ষর ও সংখ্যা দুটোই থাকতে হবে', 'e_password_again' => 'দুটো পাসওয়ার্ড মেলেনি', 'e_admin_path' => '৪ থেকে ৪০ অক্ষর, আর সাইটের কোনো পেজের নাম হতে পারবে না',
        'e_token' => 'পেজটা অনেকক্ষণ খোলা ছিল। আবার চাপুন।', 'e_database' => 'ডেটাবেসে ঢোকা গেল না। নাম, ইউজার আর পাসওয়ার্ড মিলিয়ে দেখুন।',
        'e_not_empty' => 'এই ডেটাবেসে অন্য কিছুর ডেটা আছে। সেটা নষ্ট না করতে থেমে গেছি। একটা খালি ডেটাবেস দিন।', 'e_failed' => 'ইনস্টল শেষ হয়নি। কারণ: ',
        'ready' => 'সাইট চালু', 'open' => 'সাইট দেখুন', 'panel' => 'অ্যাডমিন প্যানেল', 'panel_text' => 'ঠিকানাটা লিখে রাখুন। প্রথমবার ঢুকলে ফোনের Authenticator অ্যাপ দিয়ে দুই ধাপের লগইন চালু করতে হবে।',
        'cron' => 'ইমেইল পাঠাতে হোস্টিং প্যানেলে এই Cron প্রতি মিনিটে দিন', 'mail' => 'ইমেইলের SMTP (MAIL_...) আর পেমেন্টের কী (MEHMEDPAY_API_KEY) .env ফাইলে বসান।',
        'remove' => 'install.php নিজে মুছতে পারেনি। public ফোল্ডার থেকে হাতে মুছে দিন।',
    ],
    'en' => [
        'title' => 'Install the site', 'intro' => 'Fill in one form and the site is running. It takes about a minute.', 'other' => 'বাংলা',
        'done_before' => 'The site is already installed', 'done_before_text' => 'Delete the file install.php to be safe.',
        'needs' => 'Fix these first', 'again' => 'Then open this page again.',
        'php' => 'PHP 8.4 or newer is needed. You have: ', 'ext' => 'Turn on the PHP extension: ', 'write' => 'Make this folder writable: ',
        'vendor' => 'The vendor or public/build folder is missing. Download mehmedit-install.zip from the Releases page on GitHub, it has everything. Or run: composer install, then npm ci and npm run build',
        'root' => 'The site has to stand at the root of a domain, not in a subfolder.', 'https' => 'Turn on SSL in your hosting panel first, then open this page with https://.',
        'exposed' => 'This server shows the inner files of the project to visitors (.htaccess has no effect). Set the document root of the domain to the public folder of the project.',
        'database' => 'Database', 'database_text' => 'Create an empty MySQL database in your hosting panel and enter its details.',
        'mysql' => 'MySQL (for hosting)', 'sqlite' => 'SQLite (to try it on your own computer)',
        'db_host' => 'Host', 'db_port' => 'Port', 'db_name' => 'Database name', 'db_user' => 'User', 'db_password' => 'Database password',
        'admin' => 'Admin account', 'name' => 'Name', 'email' => 'Email', 'password' => 'Password', 'password_hint' => 'At least 12 characters, with letters and numbers', 'password_again' => 'Password again',
        'admin_path' => 'Address of the admin panel', 'admin_path_hint' => 'Write it down. Only small letters, numbers and hyphens.',
        'posts' => 'Add the 18 sample blog posts too', 'posts_hint' => 'They are published on mehmedit.com. On another domain, search engines treat an exact copy as duplicate content.',
        'submit' => 'Install', 'wait' => 'Installing, keep this page open…',
        'fix' => 'Correct the marked fields and try again.',
        'e_required' => 'This is needed', 'e_email' => 'This email is not valid', 'e_password' => '12 to 72 characters, with both letters and numbers', 'e_password_again' => 'The passwords are not the same', 'e_admin_path' => '4 to 40 characters, and not the name of a page of the site',
        'e_token' => 'The page was open for too long. Please try again.', 'e_database' => 'The database did not let us in. Check the name, user and password.',
        'e_not_empty' => 'This database holds data of something else, so nothing was changed. Use an empty database.', 'e_failed' => 'The installation did not finish. Reason: ',
        'ready' => 'The site is running', 'open' => 'Open the site', 'panel' => 'Admin panel', 'panel_text' => 'Write this address down. The first time you sign in, you set up two-step login with an authenticator app.',
        'cron' => 'To send emails, add this cron job in your hosting panel, every minute', 'mail' => 'Put your SMTP details (MAIL_...) and payment key (MEHMEDPAY_API_KEY) in the .env file.',
        'remove' => 'install.php could not delete itself. Delete it from the public folder by hand.',
    ],
];
$t = $texts[$lang];
$e = function ($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
};

$nonce = bin2hex(random_bytes(16));
header('Content-Type: text/html; charset=utf-8');
header("Content-Security-Policy: default-src 'none'; style-src 'nonce-$nonce'; script-src 'nonce-$nonce'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
header('X-Robots-Tag: noindex, nofollow');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store');

$secure = (! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
$host = strtolower(isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '');
$name = preg_replace('/:\d+$/', '', $host);
$valid = preg_match('/^[a-z0-9.-]+(:\d+)?$/', $host) === 1;
$local = in_array($name, ['localhost', '127.0.0.1'], true) || preg_match('/\.(localhost|test)$/', $name) === 1;
$origin = ($secure ? 'https://' : 'http://').$host;

$view = 'form';
$wrong = [];
$notice = '';
$removed = false;

if (file_exists("$root/.env")) {
    http_response_code(403);
    $view = 'installed';
}

$missing = [];
if ($view === 'form') {
    if (PHP_VERSION_ID < 80401) {
        $missing[] = $t['php'].PHP_VERSION;
    }
    foreach (['ctype', 'curl', 'dom', 'fileinfo', 'filter', 'iconv', 'intl', 'mbstring', 'openssl', 'pdo', 'session', 'tokenizer', 'xml'] as $extension) {
        if (! extension_loaded($extension)) {
            $missing[] = $t['ext'].$extension;
        }
    }
    if (! extension_loaded('pdo_mysql') && ! extension_loaded('pdo_sqlite')) {
        $missing[] = $t['ext'].'pdo_mysql';
    }
    foreach (['' => $root, 'storage/framework/views' => "$root/storage/framework/views", 'storage/logs' => null, 'storage/app/public' => "$root/storage/app/public", 'bootstrap/cache' => "$root/bootstrap/cache", 'public' => __DIR__] as $label => $folder) {
        if ($label === 'storage/logs') {
            $folder = "$root/storage/logs";
            if (! is_dir($folder)) {
                @mkdir($folder, 0755, true);
            }
        }
        if (! is_writable($folder)) {
            $missing[] = $t['write'].($label === '' ? basename($root) : $label);
        }
    }
    if (! file_exists("$root/vendor/autoload.php") || ! file_exists(__DIR__.'/build/manifest.json')) {
        $missing[] = $t['vendor'];
    }
    $path = strtok(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/install.php', '?');
    if (! $valid || $path !== '/install.php') {
        $missing[] = $t['root'];
    } elseif (! $secure && ! $local) {
        $missing[] = $t['https'];
    } elseif (realpath((string) $_SERVER['DOCUMENT_ROOT']) === realpath($root)) {
        // The whole project stands in the web root: make sure its .htaccess really hides it
        $answer = @file_get_contents("$origin/composer.json", false, stream_context_create(['http' => ['timeout' => 6, 'ignore_errors' => true], 'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]]));
        if (is_string($answer) && strpos($answer, '"mehmedit/website"') !== false) {
            $missing[] = $t['exposed'];
        }
    }
    if ($missing) {
        $view = 'missing';
    }
}

$input = ['db_type' => extension_loaded('pdo_mysql') ? 'mysql' : 'sqlite', 'db_host' => 'localhost', 'db_port' => '3306', 'db_name' => '', 'db_user' => '', 'db_password' => '', 'name' => '', 'email' => '', 'password' => '', 'password_again' => '', 'admin_path' => 'admin-'.bin2hex(random_bytes(3)), 'posts' => ''];
$token = isset($_COOKIE['install']) && is_string($_COOKIE['install']) && preg_match('/^[a-f0-9]{32}$/', $_COOKIE['install']) ? $_COOKIE['install'] : bin2hex(random_bytes(16));

if ($view === 'form') {
    setcookie('install', $token, ['path' => '/install.php', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Strict']);
}

if ($view === 'form' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($input as $key => $default) {
        $value = isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
        $input[$key] = strpos($key, 'password') === false ? trim($value) : $value;
    }
    $input['db_type'] = $input['db_type'] === 'sqlite' ? 'sqlite' : 'mysql';

    if (! isset($_COOKIE['install'], $_POST['token']) || ! is_string($_POST['token']) || ! hash_equals($token, $_POST['token'])) {
        $notice = $t['e_token'];
    } else {
        require "$root/vendor/autoload.php";
        $installer = new Installer($root);
        $wrong = $installer->problems($input);
        if ($wrong) {
            $notice = $t['fix'];
        } else {
            set_time_limit(300);
            ignore_user_abort(true);
            ob_start();
            try {
                $installer->run($input, $origin);
                $view = 'ready';
                $removed = @unlink(__FILE__);
            } catch (Throwable $error) {
                if ($error->getMessage() === 'database_not_empty') {
                    $notice = $t['e_not_empty'];
                } elseif (get_class($error) === 'PDOException') {
                    $notice = $t['e_database'];
                } else {
                    $secrets = array_filter([$input['db_password'], $input['password']]);
                    $notice = $t['e_failed'].mb_substr(str_replace($secrets, '***', $error->getMessage()), 0, 300);
                }
            }
            ob_end_clean();
        }
    }
    if ($view === 'form') {
        http_response_code(422);
    }
}

$field = function ($key, $type = 'text', $extra = '') use ($e, $t, &$input, &$wrong) {
    $bad = isset($wrong[$key]);
    $hint = isset($t[$key.'_hint']) ? $t[$key.'_hint'] : '';
    $value = $type === 'password' ? '' : $input[$key];
    echo '<label', $bad ? ' class="bad"' : '', '><span>', $e($t[$key]), '</span>',
    '<input name="', $key, '" type="', $type, '" value="', $e($value), '" ', $extra, $bad ? ' aria-invalid="true"' : '', '>',
    $bad ? '<small>'.$e($t['e_'.$wrong[$key]]).'</small>' : ($hint !== '' ? '<small>'.$e($hint).'</small>' : ''), '</label>';
};
?>
<!doctype html>
<html lang="<?= $lang ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $e($t['title']) ?> | mehmedit</title>
<style nonce="<?= $nonce ?>">
*{box-sizing:border-box}
body{margin:0;min-height:100vh;background:radial-gradient(60rem 40rem at 70% -10%,#17674c,transparent),#06231a;color:#eaf3ee;font:17px/1.6 "Anek Bangla","Noto Sans Bengali","Nirmala UI",system-ui,sans-serif}
main{width:min(40rem,100% - 2rem);margin:auto;padding:2rem 0 4rem}
header{display:flex;justify-content:space-between;align-items:center;margin-bottom:2.5rem}
header b{font-size:1.4rem}header b i{display:inline-block;width:3px;height:1.2em;margin-left:3px;background:#8fdcb9;vertical-align:-.2em}
a{color:#8fdcb9}
h1{font-size:clamp(1.8rem,6vw,2.6rem);line-height:1.25;margin:0 0 .5rem}h2{font-size:1.25rem;margin:0}
p{margin:.25rem 0 0;color:#b9d2c6}
form,.box{display:grid;gap:1.1rem;margin-top:1.5rem}
fieldset,.box{display:grid;gap:1rem;margin:0;padding:1.4rem;border:1px solid rgb(143 220 185/.2);border-radius:1.1rem;background:rgb(255 255 255/.045);min-width:0}
.pair{display:grid;gap:1rem;grid-template-columns:2fr 1fr}
label{display:grid;gap:.3rem;font-weight:600}
input:not([type=radio],[type=checkbox]){width:100%;min-height:3rem;padding:.6rem .9rem;border:1px solid rgb(143 220 185/.35);border-radius:.7rem;background:#041a13;color:inherit;font:inherit;font-weight:400}
input:focus-visible,button:focus-visible,a:focus-visible{outline:3px solid #e2a354;outline-offset:2px}
input[type=radio],input[type=checkbox]{width:1.2rem;height:1.2rem;margin:.2rem 0 0;accent-color:#8fdcb9}
small{font-weight:400;font-size:.9rem;color:#a9c8ba}
.bad input{border-color:#ffb1a4}.bad small,.notice{color:#ffb1a4}
.choice{grid-template-columns:auto 1fr;gap:0 .7rem;font-weight:500}.choice small{grid-column:2}
.notice{padding:.9rem 1.1rem;border:1px solid #ffb1a4;border-radius:.9rem;overflow-wrap:anywhere}
button,.button{justify-self:start;min-height:3.2rem;padding:.7rem 1.8rem;border:0;border-radius:2rem;background:#8fdcb9;color:#07301f;font:inherit;font-weight:700;cursor:pointer;text-decoration:none}
button:disabled{opacity:.6;cursor:wait}
code{display:block;padding:.8rem 1rem;border-radius:.7rem;background:#041a13;overflow-wrap:anywhere;font-size:.95rem}
ul{margin:0;padding-left:1.2rem;display:grid;gap:.6rem}
[hidden]{display:none}
@media(max-width:30rem){.pair{grid-template-columns:1fr}}
</style>
</head>
<body>
<main>
<header><b>mehmedit<i></i></b><a href="?lang=<?= $lang === 'bn' ? 'en' : 'bn' ?>"><?= $e($t['other']) ?></a></header>
<?php if ($view === 'installed') { ?>
<h1><?= $e($t['done_before']) ?></h1>
<p><?= $e($t['done_before_text']) ?></p>
<?php } elseif ($view === 'missing') { ?>
<h1><?= $e($t['needs']) ?></h1>
<div class="box"><ul><?php foreach ($missing as $one) { ?><li><?= $e($one) ?></li><?php } ?></ul></div>
<p><?= $e($t['again']) ?></p>
<?php } elseif ($view === 'ready') { ?>
<h1><?= $e($t['ready']) ?></h1>
<div class="box"><a class="button" href="/"><?= $e($t['open']) ?></a></div>
<div class="box"><h2><?= $e($t['panel']) ?></h2><code><?= $e("$origin/{$input['admin_path']}") ?></code><p><?= $e($t['panel_text']) ?></p></div>
<?php if (! $local) { ?><div class="box"><h2>Cron</h2><p><?= $e($t['cron']) ?></p><code><?= $e("php $root/artisan schedule:run") ?></code><p><?= $e($t['mail']) ?></p></div><?php } ?>
<?php if (! $removed) { ?><p class="notice"><?= $e($t['remove']) ?></p><?php } ?>
<?php } else { ?>
<h1><?= $e($t['title']) ?></h1>
<p><?= $e($t['intro']) ?></p>
<form method="post" action="/install.php?lang=<?= $lang ?>">
<?php if ($notice !== '') { ?><div class="notice" role="alert"><?= $e($notice) ?></div><?php } ?>
<input type="hidden" name="token" value="<?= $token ?>">
<fieldset>
<h2><?= $e($t['database']) ?></h2>
<?php foreach (['mysql', 'sqlite'] as $type) {
    if (extension_loaded("pdo_$type") && ($type === 'mysql' || $local)) { ?>
<label class="choice"><input type="radio" name="db_type" value="<?= $type ?>"<?= $input['db_type'] === $type ? ' checked' : '' ?>><span><?= $e($t[$type]) ?></span></label>
<?php }
    } ?>
<div id="mysql" class="box">
<p><?= $e($t['database_text']) ?></p>
<div class="pair"><?php $field('db_host');
    $field('db_port', 'text', 'inputmode="numeric" '); ?></div>
<?php $field('db_name', 'text', 'autocomplete="off" ');
    $field('db_user', 'text', 'autocomplete="off" ');
    $field('db_password', 'password', 'autocomplete="off" '); ?>
</div>
</fieldset>
<fieldset>
<h2><?= $e($t['admin']) ?></h2>
<?php $field('name', 'text', 'required autocomplete="name" ');
    $field('email', 'email', 'required autocomplete="email" ');
    $field('password', 'password', 'required minlength="12" autocomplete="new-password" ');
    $field('password_again', 'password', 'required autocomplete="new-password" ');
    $field('admin_path', 'text', 'required '); ?>
</fieldset>
<label class="choice"><input type="checkbox" name="posts" value="1"<?= $input['posts'] === '1' ? ' checked' : '' ?>><span><?= $e($t['posts']) ?></span><small><?= $e($t['posts_hint']) ?></small></label>
<button><?= $e($t['submit']) ?></button>
<p id="wait" hidden role="status"><?= $e($t['wait']) ?></p>
</form>
<script nonce="<?= $nonce ?>">
const form = document.querySelector('form');
const choose = () => { document.getElementById('mysql').hidden = form.elements.db_type?.value === 'sqlite'; };
form.addEventListener('change', choose);
form.addEventListener('submit', () => { form.querySelector('button').disabled = true; document.getElementById('wait').hidden = false; });
choose();
</script>
<?php } ?>
</main>
</body>
</html>
