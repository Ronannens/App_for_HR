<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

/**
 * Справочники: отделы и должности.
 */
final class DictionaryRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /** @return array<int, string> id => название */
    public function departments(): array
    {
        return $this->pairs('departments');
    }

    /** @return array<int, string> id => название */
    public function positions(): array
    {
        return $this->pairs('positions');
    }

    /** @return array<int, string> */
    private function pairs(string $table): array
    {
        return $this->pdo
            ->query("SELECT id, name FROM {$table} ORDER BY name")
            ->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
