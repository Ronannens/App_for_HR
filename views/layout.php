<?php

use App\Core\Config;
use App\Support\Format;

/** @var string $title */
/** @var string $content */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Format::e($title) ?> — <?= Format::e(Config::get('app_name')) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="topbar">
        <div class="container">
            <span class="topbar__logo"><?= Format::e(Config::get('app_name')) ?></span>
        </div>
    </header>

    <main class="container">
        <?= $content ?>
    </main>
</body>
</html>
