<?php

use App\Core\Config;
use App\Core\Flash;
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
    <script src="/assets/js/app.js" defer></script>
</head>
<body>
    <header class="topbar">
        <div class="container">
            <a class="topbar__logo" href="/"><?= Format::e(Config::get('app_name')) ?></a>
        </div>
    </header>

    <main class="container">
        <?php foreach (Flash::pull() as $message): ?>
            <div class="alert alert--<?= Format::e($message['type']) ?>" role="status">
                <?= Format::e($message['text']) ?>
            </div>
        <?php endforeach; ?>

        <?= $content ?>
    </main>
</body>
</html>
