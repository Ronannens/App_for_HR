<?php

use App\Models\Employee;
use App\Support\Format;

/** @var string $title */
/** @var list<Employee> $employees */
?>
<div class="page-head">
    <h1><?= Format::e($title) ?></h1>
    <span class="page-head__count">Всего: <?= count($employees) ?></span>
</div>

<?php if ($employees === []): ?>
    <p class="empty">Сотрудников пока нет.</p>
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
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
