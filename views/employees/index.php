<?php

use App\Core\Csrf;
use App\Models\Employee;
use App\Support\Format;

/** @var string $title */
/** @var list<Employee> $employees */
/** @var array<int, string> $departments */
/** @var array<int, string> $positions */
/** @var array{q: string, department: int, position: int} $filters */
/** @var bool $hasFilters */
?>
<div class="page-head">
    <h1><?= Format::e($title) ?></h1>
    <a class="btn btn--primary" href="/employees/create">+ Добавить сотрудника</a>
</div>

<form class="filters" method="get" action="/">
    <input class="filters__search" type="search" name="q"
           value="<?= Format::e($filters['q']) ?>" placeholder="Поиск по ФИО" autocomplete="off">

    <select name="department" data-autosubmit aria-label="Отдел">
        <option value="">Все отделы</option>
        <?php foreach ($departments as $id => $name): ?>
            <option value="<?= $id ?>" <?= $filters['department'] === $id ? 'selected' : '' ?>><?= Format::e($name) ?></option>
        <?php endforeach; ?>
    </select>

    <select name="position" data-autosubmit aria-label="Должность">
        <option value="">Все должности</option>
        <?php foreach ($positions as $id => $name): ?>
            <option value="<?= $id ?>" <?= $filters['position'] === $id ? 'selected' : '' ?>><?= Format::e($name) ?></option>
        <?php endforeach; ?>
    </select>

    <button class="btn" type="submit">Найти</button>
    <?php if ($hasFilters): ?>
        <a class="btn btn--ghost" href="/">Сбросить</a>
    <?php endif; ?>
</form>

<p class="count"><?= $hasFilters ? 'Найдено' : 'Всего' ?>: <?= count($employees) ?></p>

<?php if ($employees === []): ?>
    <p class="empty"><?= $hasFilters ? 'По вашему запросу сотрудников не найдено.' : 'Сотрудников пока нет.' ?></p>
<?php else: ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ФИО</th>
                    <th>Дата рождения</th>
                    <th>Паспорт</th>
                    <th>Контакты</th>
                    <th>Адрес проживания</th>
                    <th>Отдел</th>
                    <th>Должность</th>
                    <th class="num">Зарплата</th>
                    <th>Принят</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($employees as $e): ?>
                <tr class="<?= $e->isFired() ? 'is-fired' : '' ?>">
                    <td class="nowrap"><strong><?= Format::e($e->fullName) ?></strong></td>
                    <td class="nowrap"><?= Format::date($e->birthDate) ?></td>
                    <td class="nowrap"><?= Format::passport($e->passport) ?></td>
                    <td class="nowrap"><?= Format::phone($e->phone) ?></td>
                    <td><?= Format::e($e->address) ?></td>
                    <td><?= Format::e($e->departmentName) ?></td>
                    <td><?= Format::e($e->positionName) ?></td>
                    <td class="num nowrap"><?= Format::money($e->salary) ?></td>
                    <td class="nowrap"><?= Format::date($e->hiredAt) ?></td>
                    <td class="nowrap">
                        <?php if ($e->isFired()): ?>
                            <span class="badge badge--fired" title="Дата увольнения: <?= Format::date($e->firedAt) ?>">Уволен</span>
                        <?php else: ?>
                            <span class="badge badge--active">Работает</span>
                        <?php endif; ?>
                    </td>
                    <td class="nowrap">
                        <?php if ($e->isFired()): ?>
                            <span class="btn btn--sm is-disabled" title="Редактирование недоступно: сотрудник уволен">Изменить</span>
                        <?php else: ?>
                            <div class="actions">
                                <a class="btn btn--sm" href="/employees/<?= $e->id ?>/edit">Изменить</a>
                                <form method="post" action="/employees/<?= $e->id ?>/fire"
                                      data-confirm="Уволить сотрудника «<?= Format::e($e->fullName) ?>»? После увольнения редактирование будет недоступно.">
                                    <?= Csrf::field() ?>
                                    <button class="btn btn--sm btn--danger" type="submit">Уволить</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
