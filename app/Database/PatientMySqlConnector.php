<?php

declare(strict_types=1);

namespace App\Database;

use Illuminate\Database\Connectors\MySqlConnector;
use PDO;
use Throwable;

/**
 * The hosting allows about 20 new database connections a second for the whole account and refuses the rest.
 * A search engine reading many pages at once would meet error pages, so a refused connection waits for the next second.
 */
class PatientMySqlConnector extends MySqlConnector
{
    /**
     * @param  string  $dsn
     * @param  array<string, mixed>  $config
     * @param  array<int, mixed>  $options
     */
    public function createConnection($dsn, array $config, array $options): PDO
    {
        return retry([200, 400, 700, 1000], fn (): PDO => $this->open($dsn, $config, $options), when: self::refused(...));
    }

    public static function refused(Throwable $e): bool
    {
        return str_contains($e->getMessage(), '[2002] Operation not permitted');
    }

    /**
     * @param  array<string, mixed>  $config
     * @param  array<int, mixed>  $options
     */
    protected function open(string $dsn, array $config, array $options): PDO
    {
        return parent::createConnection($dsn, $config, $options);
    }
}
