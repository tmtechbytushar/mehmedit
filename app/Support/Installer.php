<?php

declare(strict_types=1);

namespace App\Support;

use App\Http\Controllers\LandingController;
use App\Models\Admin;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PostSeeder;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use PDO;
use RuntimeException;
use Throwable;

/**
 * The work behind public/install.php: writes .env, builds the tables and creates the first admin.
 * It only ever runs on a copy without .env, and never touches a database that belongs to something else.
 */
final class Installer
{
    /** First parts of addresses the site itself uses. */
    private const array TAKEN = ['en', 'services', 'blog', 'work', 'about', 'contact', 'privacy', 'terms', 'search', 'more-services', 'login', 'register', 'logout', 'account', 'orders', 'checkout', 'webhooks', 'locale', 'storage', 'build', 'film', 'img', 'css', 'js', 'fonts', 'up', 'livewire', 'user', 'install'];

    public function __construct(private readonly string $root) {}

    public function installed(): bool
    {
        return file_exists("$this->root/.env");
    }

    /**
     * What is wrong with the answers: the field and the key of its message.
     *
     * @param  array<string, string>  $input
     * @return array<string, string>
     */
    public function problems(array $input): array
    {
        $length = strlen($input['password']);

        return array_filter([
            'db_name' => $input['db_type'] === 'mysql' && $input['db_name'] === '' ? 'required' : null,
            'db_user' => $input['db_type'] === 'mysql' && $input['db_user'] === '' ? 'required' : null,
            'db_port' => $input['db_type'] === 'mysql' && ! ctype_digit($input['db_port']) ? 'required' : null,
            'name' => $input['name'] === '' || mb_strlen($input['name']) > 120 ? 'required' : null,
            'email' => filter_var($input['email'], FILTER_VALIDATE_EMAIL) === false || strlen($input['email']) > 190 ? 'email' : null,
            'password' => $length < 12 || $length > 72 || ! preg_match('/\pL/u', $input['password']) || ! preg_match('/\pN/u', $input['password']) ? 'password' : null,
            'password_again' => $input['password'] !== $input['password_again'] ? 'password_again' : null,
            'admin_path' => ! preg_match('/^[a-z0-9][a-z0-9-]{3,39}$/', $input['admin_path']) || in_array($input['admin_path'], self::TAKEN, true) || isset(LandingController::PAGES[$input['admin_path']]) ? 'admin_path' : null,
        ]);
    }

    /** @param  array<string, string>  $input */
    public function run(array $input, string $origin): void
    {
        if ($this->installed()) {
            throw new RuntimeException('Already installed.');
        }

        $host = (string) parse_url($origin, PHP_URL_HOST);
        $local = self::isLocal($host);
        if (! $local && ! str_starts_with($origin, 'https://')) {
            throw new RuntimeException('HTTPS is required.');
        }

        $mysql = $input['db_type'] === 'mysql';
        $this->checkDatabase($input);

        $linked = $this->linkStorage();
        $values = [
            'APP_ENV' => $local ? 'local' : 'production',
            'APP_DEBUG' => 'false',
            'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
            'APP_URL' => $origin,
            'LOG_LEVEL' => 'warning',
            'SESSION_SECURE_COOKIE' => str_starts_with($origin, 'https://') ? 'true' : 'false',
            'ADMIN_PATH' => $input['admin_path'],
            'MAIL_FROM_ADDRESS' => 'hello@'.(str_contains($host, '.') ? $host : 'example.com'),
            'PUBLIC_DISK_IN_WEB_ROOT' => $linked ? 'false' : 'true',
            'DB_CONNECTION' => $mysql ? 'mysql' : 'sqlite',
            ...($mysql ? [
                'DB_HOST' => $input['db_host'], 'DB_PORT' => $input['db_port'], 'DB_DATABASE' => $input['db_name'],
                'DB_USERNAME' => $input['db_user'], 'DB_PASSWORD' => $input['db_password'],
            ] : []),
        ];

        // "x" fails when the file is there, so two visitors can never install at the same time
        $file = @fopen("$this->root/.env", 'x') ?: throw new RuntimeException('.env could not be written.');
        fwrite($file, self::env((string) file_get_contents("$this->root/.env.example"), $values));
        fclose($file);
        @chmod("$this->root/.env", 0600);

        try {
            $app = $this->boot();
            $artisan = $app->make(Kernel::class);
            $artisan->call('migrate', ['--force' => true]);
            $artisan->call('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true]);
            if ($input['posts'] === '1') {
                $artisan->call('db:seed', ['--class' => PostSeeder::class, '--force' => true]);
            }
            Admin::query()->updateOrCreate(['email' => $input['email']], ['name' => $input['name'], 'password' => $input['password']]);
        } catch (Throwable $error) {
            // Without .env the form can be sent again; the tables made so far are recognised
            @unlink("$this->root/.env");
            throw $error;
        }

        $robots = "$this->root/public/robots.txt";
        @file_put_contents($robots, preg_replace('#^Sitemap: .*$#m', "Sitemap: $origin/sitemap.xml", (string) file_get_contents($robots)));
    }

    public static function isLocal(string $host): bool
    {
        return in_array($host, ['localhost', '127.0.0.1', '[::1]'], true) || str_ends_with($host, '.localhost') || str_ends_with($host, '.test');
    }

    /**
     * .env.example with these values filled in.
     *
     * @param  array<string, string>  $values
     */
    public static function env(string $example, array $values): string
    {
        foreach ($values as $name => $value) {
            if (preg_match('/[\x00-\x1F\x7F]/', $value)) {
                throw new RuntimeException("$name contains a character that is not allowed.");
            }

            $plain = preg_match('#^[A-Za-z0-9_.:/=+-]*$#', $value) === 1;
            $line = $name.'='.($plain ? $value : '"'.addcslashes($value, '\\"$').'"');
            $example = preg_replace_callback("/^(# ?)?$name=.*$/m", fn (): string => $line, $example, 1, $found);
            if (! $found) {
                $example = rtrim((string) $example)."\n$line\n";
            }
        }

        return (string) $example;
    }

    /** @param  array<string, string>  $input */
    private function checkDatabase(array $input): void
    {
        if ($input['db_type'] !== 'mysql') {
            $file = "$this->root/database/database.sqlite";
            file_exists($file) || @touch($file) ?: throw new RuntimeException('The database folder cannot be written to.');
            $pdo = new PDO("sqlite:$file");
            $tables = $pdo->query("select name from sqlite_master where type = 'table' and name not like 'sqlite_%'");
        } else {
            if (preg_match('/[;\s]/', $input['db_host'].$input['db_name'])) {
                throw new RuntimeException('The database name or host is not valid.');
            }
            $pdo = new PDO("mysql:host={$input['db_host']};port={$input['db_port']};dbname={$input['db_name']};charset=utf8mb4", $input['db_user'], $input['db_password'], [PDO::ATTR_TIMEOUT => 8]);
            $tables = $pdo->query('show tables');
        }

        $names = $tables->fetchAll(PDO::FETCH_COLUMN);
        if ($names === []) {
            return;
        }

        // An earlier attempt that stopped halfway may go on; anything else is somebody's data
        $ours = array_map(fn (string $file): string => basename($file, '.php'), glob("$this->root/database/migrations/*.php") ?: []);
        $ran = in_array('migrations', $names, true) ? $pdo->query('select migration from migrations')->fetchAll(PDO::FETCH_COLUMN) : ['unknown'];
        if (array_diff($ran, $ours) !== []) {
            throw new RuntimeException('database_not_empty');
        }
    }

    /** Uploaded pictures are served from public/storage. Some hosts forbid symbolic links; then they are kept there directly. */
    private function linkStorage(): bool
    {
        $link = "$this->root/public/storage";
        if (is_link($link)) {
            return true;
        }
        if (! is_dir($link) && function_exists('symlink') && @symlink("$this->root/storage/app/public", $link)) {
            return true;
        }
        is_dir($link) || @mkdir($link, 0755);

        return false;
    }

    private function boot(): Application
    {
        /** @var Application $app */
        $app = require "$this->root/bootstrap/app.php";
        $app->make(Kernel::class)->bootstrap();

        return $app;
    }
}
