<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Models\Employee;
use App\Support\Format;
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
     * Сотрудники с фильтрами: сначала работающие, затем уволенные; внутри — по ФИО.
     *
     * @param array{q?: string, department?: int, position?: int} $filters
     * @return list<Employee>
     */
    public function findAll(array $filters = []): array
    {
        $where  = [];
        $params = [];

        $q = Format::searchKey($filters['q'] ?? '');
        if ($q !== '') {
            $where[]      = 'instr(search_key(e.full_name), :q) > 0';
            $params[':q'] = $q;
        }

        if (($filters['department'] ?? 0) > 0) {
            $where[]               = 'e.department_id = :department';
            $params[':department'] = $filters['department'];
        }

        if (($filters['position'] ?? 0) > 0) {
            $where[]             = 'e.position_id = :position';
            $params[':position'] = $filters['position'];
        }

        $sql = self::SELECT
            . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
            . ' ORDER BY (e.fired_at IS NOT NULL), e.full_name, e.id';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $employees = [];
        foreach ($stmt as $row) {
            $employees[] = Employee::fromRow($row);
        }

        return $employees;
    }

    public function find(int $id): ?Employee
    {
        $stmt = $this->pdo->prepare(self::SELECT . ' WHERE e.id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ? Employee::fromRow($row) : null;
    }

    /**
     * @param array<string, mixed> $data проверенные данные (см. EmployeeValidator)
     * @return int id созданного сотрудника
     */
    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO employees
                (full_name, birth_date, passport, phone, address, department_id, position_id, salary, hired_at)
             VALUES
                (:full_name, :birth_date, :passport, :phone, :address, :department_id, :position_id, :salary, :hired_at)'
        );
        $stmt->execute($this->bind($data));

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Обновляет данные. Уволенных не трогает.
     *
     * @param array<string, mixed> $data
     * @return bool false — сотрудника нет или он уже уволен
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE employees SET
                full_name = :full_name, birth_date = :birth_date, passport = :passport,
                phone = :phone, address = :address, department_id = :department_id,
                position_id = :position_id, salary = :salary, hired_at = :hired_at,
                updated_at = datetime('now')
             WHERE id = :id AND fired_at IS NULL"
        );
        $stmt->execute($this->bind($data) + [':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Увольнение: ставит дату fired_at (сегодня, но не раньше даты приёма).
     * Запись остаётся в таблице.
     *
     * @return bool false — сотрудника нет или он уже уволен
     */
    public function fire(int $id, string $today): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE employees
             SET fired_at = max(:today, hired_at), updated_at = datetime('now')
             WHERE id = :id AND fired_at IS NULL"
        );
        $stmt->execute([':today' => $today, ':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    /** Есть ли уже сотрудник с таким паспортом (кроме $exceptId). */
    public function passportExists(string $passport, ?int $exceptId = null): bool
    {
        $sql    = 'SELECT 1 FROM employees WHERE passport = :passport';
        $params = [':passport' => $passport];

        if ($exceptId !== null) {
            $sql            .= ' AND id <> :id';
            $params[':id']   = $exceptId;
        }

        $stmt = $this->pdo->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        return (bool) $stmt->fetchColumn();
    }

    /**
     * @param array<string, mixed> $d
     * @return array<string, mixed>
     */
    private function bind(array $d): array
    {
        return [
            ':full_name'     => $d['full_name'],
            ':birth_date'    => $d['birth_date'],
            ':passport'      => $d['passport'],
            ':phone'         => $d['phone'],
            ':address'       => $d['address'],
            ':department_id' => $d['department_id'],
            ':position_id'   => $d['position_id'],
            ':salary'        => $d['salary'],
            ':hired_at'      => $d['hired_at'],
        ];
    }
}
