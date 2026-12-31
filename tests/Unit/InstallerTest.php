<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\Installer;
use Dotenv\Dotenv;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class InstallerTest extends TestCase
{
    private const array ANSWERS = ['db_type' => 'mysql', 'db_host' => 'localhost', 'db_port' => '3306', 'db_name' => 'site', 'db_user' => 'site', 'db_password' => '', 'name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'a-long-password-1', 'password_again' => 'a-long-password-1', 'admin_path' => 'panel-1234', 'posts' => ''];

    /** @return list<array{string}> */
    public static function passwords(): array
    {
        return [['simple123'], ['with space'], ['a"b\'c'], ['$HOME ${APP_NAME}'], ['back\\slash\\'], ['hash # tag'], ['বাংলা=১২৩'], ['\\"; X=1']];
    }

    #[DataProvider('passwords')]
    public function test_any_database_password_survives_the_env_file(string $password): void
    {
        $example = (string) file_get_contents(dirname(__DIR__, 2).'/.env.example');
        $env = Dotenv::parse(Installer::env($example, ['DB_PASSWORD' => $password, 'APP_ENV' => 'production', 'NEW_ONE' => 'x']));

        $this->assertSame([$password, 'production', 'x'], [$env['DB_PASSWORD'], $env['APP_ENV'], $env['NEW_ONE']]);
        $this->assertCount(count(Dotenv::parse($example)) + 2, $env);
    }

    public function test_a_value_cannot_add_lines_to_the_env_file(): void
    {
        $this->expectException(RuntimeException::class);
        Installer::env('DB_PASSWORD=', ['DB_PASSWORD' => "x\nAPP_DEBUG=true"]);
    }

    public function test_answers_are_checked(): void
    {
        $installer = new Installer('/nowhere');

        $this->assertSame([], $installer->problems(self::ANSWERS));
        foreach (['name' => '', 'email' => 'nobody', 'password' => 'short1', 'admin_path' => 'blog', 'db_name' => '', 'db_port' => 'x'] as $field => $value) {
            $this->assertArrayHasKey($field, $installer->problems([...self::ANSWERS, $field => $value]));
        }
        $this->assertArrayHasKey('admin_path', $installer->problems([...self::ANSWERS, 'admin_path' => 'web-design-rajshahi']));
        $this->assertArrayHasKey('password_again', $installer->problems([...self::ANSWERS, 'password_again' => 'other-password-1']));
    }

    public function test_an_installed_site_is_never_installed_again(): void
    {
        $root = sys_get_temp_dir().'/installer-'.bin2hex(random_bytes(4));
        mkdir($root);
        file_put_contents("$root/.env", 'APP_KEY=kept');

        try {
            $this->expectExceptionMessage('Already installed.');
            (new Installer($root))->run(self::ANSWERS, 'https://example.com');
        } finally {
            $this->assertSame('APP_KEY=kept', file_get_contents("$root/.env"));
            unlink("$root/.env");
            rmdir($root);
        }
    }
}
