<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Repositories\EmployeeRepository;

final class EmployeeController
{
    public function __construct(
        private readonly EmployeeRepository $employees = new EmployeeRepository(),
    ) {
    }

    /** Таблица всех сотрудников. */
    public function index(): string
    {
        return View::render('employees/index', [
            'title'     => 'Сотрудники',
            'employees' => $this->employees->findAll(),
        ]);
    }
}
