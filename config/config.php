<?php

declare(strict_types=1);

return [
    'app_name' => 'HR — кадровый учёт',
    // Часовой пояс: от него зависит «сегодняшняя» дата при увольнении
    'timezone' => 'Europe/Moscow',
    // Файл SQLite создаётся командой: php database/migrate.php --seed
    'db_path'  => __DIR__ . '/../database/hr.sqlite',
];
