<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Сотрудник (данные одной строки таблицы).
 */
final class Employee
{
    public function __construct(
        public readonly int $id,
        public readonly string $fullName,
        public readonly string $birthDate,   // YYYY-MM-DD
        public readonly string $passport,    // 10 цифр
        public readonly string $phone,       // 11 цифр
        public readonly string $address,
        public readonly int $departmentId,
        public readonly string $departmentName,
        public readonly int $positionId,
        public readonly string $positionName,
        public readonly int $salary,         // рубли
        public readonly string $hiredAt,     // YYYY-MM-DD
        public readonly ?string $firedAt,    // YYYY-MM-DD или null
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            fullName: (string) $row['full_name'],
            birthDate: (string) $row['birth_date'],
            passport: (string) $row['passport'],
            phone: (string) $row['phone'],
            address: (string) $row['address'],
            departmentId: (int) $row['department_id'],
            departmentName: (string) $row['department_name'],
            positionId: (int) $row['position_id'],
            positionName: (string) $row['position_name'],
            salary: (int) $row['salary'],
            hiredAt: (string) $row['hired_at'],
            firedAt: $row['fired_at'] !== null ? (string) $row['fired_at'] : null,
        );
    }

    public function isFired(): bool
    {
        return $this->firedAt !== null;
    }
}
