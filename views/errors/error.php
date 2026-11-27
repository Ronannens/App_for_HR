<?php

use App\Support\Format;

/** @var int $code */
/** @var string $message */
?>
<div class="error-page">
    <div class="error-page__code"><?= (int) $code ?></div>
    <p><?= Format::e($message) ?></p>
    <a class="btn" href="/">← К списку сотрудников</a>
</div>
