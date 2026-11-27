<?php

use App\Core\Csrf;
use App\Support\Format;

/** @var string $title */
/** @var string $action */
/** @var array<string, string> $values */
/** @var array<string, string> $errors */
/** @var array<int, string> $departments */
/** @var array<int, string> $positions */

$v = static fn (string $field): string => Format::e($values[$field] ?? '');
$cls = static fn (string $field): string => isset($errors[$field]) ? ' field--error' : '';
$err = static fn (string $field): string => isset($errors[$field])
    ? '<span class="field__error">' . Format::e($errors[$field]) . '</span>'
    : '';
$today = date('Y-m-d');
?>
<div class="page-head">
    <h1><?= Format::e($title) ?></h1>
</div>

<?php if ($errors): ?>
    <div class="alert alert--error" role="alert">Проверьте форму: некоторые поля заполнены неверно.</div>
<?php endif; ?>

<form class="form" method="post" action="<?= Format::e($action) ?>" novalidate>
    <?= Csrf::field() ?>

    <div class="form__grid">
        <label class="field field--wide<?= $cls('full_name') ?>">
            <span class="field__label">ФИО</span>
            <input type="text" name="full_name" value="<?= $v('full_name') ?>" maxlength="150"
                   placeholder="Иванов Иван Иванович" autocomplete="off" required>
            <?= $err('full_name') ?>
        </label>

        <label class="field<?= $cls('birth_date') ?>">
            <span class="field__label">Дата рождения</span>
            <input type="date" name="birth_date" value="<?= $v('birth_date') ?>" max="<?= $today ?>" required>
            <?= $err('birth_date') ?>
        </label>

        <label class="field<?= $cls('passport') ?>">
            <span class="field__label">Серия и номер паспорта</span>
            <input type="text" name="passport" value="<?= $v('passport') ?>" data-mask="passport"
                   inputmode="numeric" placeholder="0000 000000" autocomplete="off"
                   pattern="\d{4} \d{6}" title="4 цифры серии и 6 цифр номера" required>
            <?= $err('passport') ?>
        </label>

        <label class="field<?= $cls('phone') ?>">
            <span class="field__label">Телефон</span>
            <input type="tel" name="phone" value="<?= $v('phone') ?>" data-mask="phone"
                   inputmode="tel" placeholder="+7 (900) 000-00-00" autocomplete="off"
                   pattern="\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}" title="Формат: +7 (900) 000-00-00" required>
            <?= $err('phone') ?>
        </label>

        <label class="field field--wide<?= $cls('address') ?>">
            <span class="field__label">Адрес проживания</span>
            <input type="text" name="address" value="<?= $v('address') ?>" maxlength="255"
                   placeholder="г. Москва, ул. Ленина, д. 10, кв. 25" autocomplete="off" required>
            <?= $err('address') ?>
        </label>

        <label class="field<?= $cls('department_id') ?>">
            <span class="field__label">Отдел</span>
            <select name="department_id" required>
                <option value="">— выберите —</option>
                <?php foreach ($departments as $id => $name): ?>
                    <option value="<?= $id ?>" <?= (string) $id === ($values['department_id'] ?? '') ? 'selected' : '' ?>><?= Format::e($name) ?></option>
                <?php endforeach; ?>
            </select>
            <?= $err('department_id') ?>
        </label>

        <label class="field<?= $cls('position_id') ?>">
            <span class="field__label">Должность</span>
            <select name="position_id" required>
                <option value="">— выберите —</option>
                <?php foreach ($positions as $id => $name): ?>
                    <option value="<?= $id ?>" <?= (string) $id === ($values['position_id'] ?? '') ? 'selected' : '' ?>><?= Format::e($name) ?></option>
                <?php endforeach; ?>
            </select>
            <?= $err('position_id') ?>
        </label>

        <label class="field<?= $cls('salary') ?>">
            <span class="field__label">Зарплата, ₽</span>
            <input type="number" name="salary" value="<?= $v('salary') ?>" min="1" step="1"
                   inputmode="numeric" placeholder="85000" required>
            <?= $err('salary') ?>
        </label>

        <label class="field<?= $cls('hired_at') ?>">
            <span class="field__label">Дата принятия на работу</span>
            <input type="date" name="hired_at" value="<?= $v('hired_at') ?>" required>
            <?= $err('hired_at') ?>
        </label>
    </div>

    <div class="form__actions">
        <button class="btn btn--primary" type="submit">Сохранить</button>
        <a class="btn btn--ghost" href="/">Отмена</a>
    </div>
</form>
