<?php

declare(strict_types=1);

namespace App\Core;

use App\Support\Format;
use PDO;
use Pdo\Sqlite;
use RuntimeException;

/**
 * Единая точка подключения к SQLite.
 */
final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection === null) {
            $path = Config::get('db_path');

            if (!is_file($path)) {
                throw new RuntimeException(
                    'БД не найдена. Создайте её командой: php database/migrate.php --seed'
                );
            }

            $pdo = new Sqlite('sqlite:' . $path);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->exec('PRAGMA foreign_keys = ON');

            // lower()/LIKE в SQLite не понимают кириллицу, поэтому поиск по ФИО
            // идёт через свою функцию (нижний регистр + «ё» → «е»).
            $pdo->createFunction('search_key', [Format::class, 'searchKey'], 1);

            self::$connection = $pdo;
        }

        return self::$connection;
    }
}
