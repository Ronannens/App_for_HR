<?php

declare(strict_types=1);

/**
 * Создание БД из schema.sql.
 *
 * Использование:
 *   php database/migrate.php            — создать таблицы (если их ещё нет)
 *   php database/migrate.php --seed     — + загрузить тестовые данные
 *   php database/migrate.php --fresh    — удалить файл БД и создать заново
 *   php database/migrate.php --fresh --seed
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Только для запуска из консоли.');
}

$config = require __DIR__ . '/../config/config.php';
$dbPath = $config['db_path'];
$flags  = array_slice($argv, 1);

if (in_array('--fresh', $flags, true) && is_file($dbPath)) {
    unlink($dbPath);
    echo "Старая БД удалена.\n";
}

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

$pdo->exec((string) file_get_contents(__DIR__ . '/schema.sql'));
echo "Схема применена: {$dbPath}\n";

if (in_array('--seed', $flags, true)) {
    $count = (int) $pdo->query('SELECT COUNT(*) FROM employees')->fetchColumn();
    if ($count > 0) {
        echo "Пропуск seed: в таблице employees уже есть данные (используйте --fresh).\n";
    } else {
        $pdo->exec((string) file_get_contents(__DIR__ . '/seed.sql'));
        echo "Тестовые данные загружены.\n";
    }
}
