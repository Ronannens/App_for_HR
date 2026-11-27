<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Employee;
use App\Repositories\DictionaryRepository;
use App\Repositories\EmployeeRepository;
use App\Support\EmployeeValidator;
use App\Support\Format;

final class EmployeeController
{
    public function __construct(
        private readonly EmployeeRepository $employees = new EmployeeRepository(),
        private readonly DictionaryRepository $dictionaries = new DictionaryRepository(),
    ) {
    }

    /** Таблица сотрудников с фильтрами и поиском по ФИО. */
    public function index(Request $request): string
    {
        $filters = [
            'q'          => trim($request->query('q')),
            'department' => (int) $request->query('department'),
            'position'   => (int) $request->query('position'),
        ];

        return View::render('employees/index', [
            'title'       => 'Сотрудники',
            'employees'   => $this->employees->findAll($filters),
            'departments' => $this->dictionaries->departments(),
            'positions'   => $this->dictionaries->positions(),
            'filters'     => $filters,
            'hasFilters'  => $filters['q'] !== '' || $filters['department'] > 0 || $filters['position'] > 0,
        ]);
    }

    /** Форма создания. */
    public function create(Request $request): string
    {
        $values = array_fill_keys(EmployeeValidator::FIELDS, '');
        $values['hired_at'] = date('Y-m-d');

        return $this->form('Новый сотрудник', '/employees', $values, []);
    }

    public function store(Request $request): string
    {
        $this->guardCsrf($request);

        $result = $this->validate($request->only(EmployeeValidator::FIELDS), null);
        if ($result['errors']) {
            http_response_code(422);

            return $this->form('Новый сотрудник', '/employees', $request->only(EmployeeValidator::FIELDS), $result['errors']);
        }

        $this->employees->create($result['data']);
        Flash::success('Сотрудник «' . $result['data']['full_name'] . '» добавлен.');
        Response::redirect('/');
    }

    /** Форма редактирования (для уволенных недоступна). */
    public function edit(Request $request, int $id): string
    {
        $employee = $this->editableEmployee($id);

        return $this->form('Редактирование: ' . $employee->fullName, '/employees/' . $id, [
            'full_name'     => $employee->fullName,
            'birth_date'    => $employee->birthDate,
            'passport'      => Format::passport($employee->passport),
            'phone'         => Format::phone($employee->phone),
            'address'       => $employee->address,
            'department_id' => (string) $employee->departmentId,
            'position_id'   => (string) $employee->positionId,
            'salary'        => (string) $employee->salary,
            'hired_at'      => $employee->hiredAt,
        ], []);
    }

    public function update(Request $request, int $id): string
    {
        $this->guardCsrf($request);
        $employee = $this->editableEmployee($id);

        $result = $this->validate($request->only(EmployeeValidator::FIELDS), $id);
        if ($result['errors']) {
            http_response_code(422);

            return $this->form(
                'Редактирование: ' . $employee->fullName,
                '/employees/' . $id,
                $request->only(EmployeeValidator::FIELDS),
                $result['errors'],
            );
        }

        if (!$this->employees->update($id, $result['data'])) {
            Flash::error('Не удалось сохранить: сотрудник уже уволен.');
            Response::redirect('/');
        }

        Flash::success('Данные сотрудника «' . $result['data']['full_name'] . '» сохранены.');
        Response::redirect('/');
    }

    /** Увольнение: запись остаётся в таблице с меткой «Уволен». */
    public function fire(Request $request, int $id): string
    {
        $this->guardCsrf($request);

        $employee = $this->employees->find($id);
        if ($employee === null) {
            Response::abort(404, 'Сотрудник не найден.');
        }

        if ($this->employees->fire($id, date('Y-m-d'))) {
            Flash::success('Сотрудник «' . $employee->fullName . '» уволен.');
        } else {
            Flash::error('Сотрудник «' . $employee->fullName . '» уже уволен.');
        }

        Response::redirect('/');
    }

    /**
     * Находит сотрудника для редактирования; уволенных редактировать нельзя.
     */
    private function editableEmployee(int $id): Employee
    {
        $employee = $this->employees->find($id);
        if ($employee === null) {
            Response::abort(404, 'Сотрудник не найден.');
        }

        if ($employee->isFired()) {
            Flash::error('Сотрудник «' . $employee->fullName . '» уволен — редактирование недоступно.');
            Response::redirect('/');
        }

        return $employee;
    }

    /**
     * @param array<string, string> $input
     * @return array{data: array<string, mixed>, errors: array<string, string>}
     */
    private function validate(array $input, ?int $exceptId): array
    {
        $validator = new EmployeeValidator(
            array_keys($this->dictionaries->departments()),
            array_keys($this->dictionaries->positions()),
        );

        $result = $validator->validate($input);

        if (!isset($result['errors']['passport'])
            && $this->employees->passportExists($result['data']['passport'], $exceptId)) {
            $result['errors']['passport'] = 'Сотрудник с таким паспортом уже есть в базе.';
        }

        return $result;
    }

    /**
     * @param array<string, string> $values
     * @param array<string, string> $errors
     */
    private function form(string $title, string $action, array $values, array $errors): string
    {
        return View::render('employees/form', [
            'title'       => $title,
            'action'      => $action,
            'values'      => $values,
            'errors'      => $errors,
            'departments' => $this->dictionaries->departments(),
            'positions'   => $this->dictionaries->positions(),
        ]);
    }

    private function guardCsrf(Request $request): void
    {
        if (!Csrf::verify($request->input('_token'))) {
            Response::abort(419, 'Сессия устарела. Вернитесь назад, обновите страницу и повторите действие.');
        }
    }
}
