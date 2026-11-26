<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Models\Employee;
use PDO;

/**
 * Работа с таблицей employees. Весь SQL по сотрудникам живёт здесь.
 */
final class EmployeeRepository
{
    private const SELECT = <<<SQL
        SELECT
            e.id, e.full_name, e.birth_date, e.passport, e.phone, e.address,
            e.department_id, d.name AS department_name,
            e.position_id,   p.name AS position_name,
            e.salary, e.hired_at, e.fired_at
        FROM employees e
        JOIN departments d ON d.id = e.department_id
        JOIN positions   p ON p.id = e.position_id
        SQL;

    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Все сотрудники: сначала работающие, затем уволенные; внутри — по ФИО.
     *
     * @return list<Employee>
     */
    public function findAll(): array
    {
        $sql = self::SELECT . ' ORDER BY (e.fired_at IS NOT NULL), e.full_name, e.id';

        $employees = [];
        foreach ($this->pdo->query($sql) as $row) {
            $employees[] = Employee::fromRow($row);
        }

        return $employees;
    }
}
