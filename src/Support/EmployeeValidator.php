<?php

declare(strict_types=1);

namespace App\Support;

use DateTimeImmutable;

/**
 * Проверка и нормализация данных формы сотрудника.
 * Паспорт и телефон приводятся к «чистым» цифрам — так они хранятся в БД.
 */
final class EmployeeValidator
{
    public const FIELDS = [
        'full_name', 'birth_date', 'passport', 'phone', 'address',
        'department_id', 'position_id', 'salary', 'hired_at',
    ];

    private const MIN_AGE = 16;
    private const MAX_AGE = 100;

    /**
     * @param list<int> $departmentIds допустимые id отделов
     * @param list<int> $positionIds   допустимые id должностей
     */
    public function __construct(
        private readonly array $departmentIds,
        private readonly array $positionIds,
    ) {
    }

    /**
     * @param array<string, string> $input
     * @return array{data: array<string, mixed>, errors: array<string, string>}
     */
    public function validate(array $input): array
    {
        $errors = [];
        $data   = [];
        $today  = new DateTimeImmutable('today');

        // ФИО
        $name = trim((string) preg_replace('/\s+/u', ' ', $input['full_name'] ?? ''));
        if ($name === '') {
            $errors['full_name'] = 'Введите ФИО.';
        } elseif (!preg_match('/^\p{L}[\p{L}\-\' .]*$/u', $name)) {
            $errors['full_name'] = 'ФИО может содержать только буквы, пробелы, дефис и апостроф.';
        } elseif (count(explode(' ', $name)) < 2) {
            $errors['full_name'] = 'Укажите фамилию и имя (отчество — при наличии).';
        } elseif (mb_strlen($name) > 150) {
            $errors['full_name'] = 'ФИО слишком длинное (максимум 150 символов).';
        }
        $data['full_name'] = $name;

        // Дата рождения
        $birth = $this->parseDate($input['birth_date'] ?? '');
        if ($birth === null) {
            $errors['birth_date'] = 'Укажите корректную дату рождения.';
        } elseif ($birth > $today->modify('-' . self::MIN_AGE . ' years')) {
            $errors['birth_date'] = 'Сотруднику должно быть не меньше ' . self::MIN_AGE . ' лет.';
        } elseif ($birth < $today->modify('-' . self::MAX_AGE . ' years')) {
            $errors['birth_date'] = 'Проверьте дату рождения.';
        }
        $data['birth_date'] = $birth?->format('Y-m-d') ?? '';

        // Паспорт: 4 цифры серии + 6 цифр номера
        $passport = (string) preg_replace('/\D/', '', $input['passport'] ?? '');
        if (strlen($passport) !== 10) {
            $errors['passport'] = 'Паспорт: 4 цифры серии и 6 цифр номера (0000 000000).';
        }
        $data['passport'] = $passport;

        // Телефон: приводим к 7XXXXXXXXXX
        $phone = (string) preg_replace('/\D/', '', $input['phone'] ?? '');
        if (strlen($phone) === 11 && $phone[0] === '8') {
            $phone = '7' . substr($phone, 1);
        } elseif (strlen($phone) === 10) {
            $phone = '7' . $phone;
        }
        if (!preg_match('/^7\d{10}$/', $phone)) {
            $errors['phone'] = 'Телефон: +7 (000) 000-00-00.';
        }
        $data['phone'] = $phone;

        // Адрес
        $address = trim((string) preg_replace('/\s+/u', ' ', $input['address'] ?? ''));
        if ($address === '') {
            $errors['address'] = 'Введите адрес проживания.';
        } elseif (mb_strlen($address) > 255) {
            $errors['address'] = 'Адрес слишком длинный (максимум 255 символов).';
        }
        $data['address'] = $address;

        // Отдел и должность
        $departmentId = (int) ($input['department_id'] ?? 0);
        if (!in_array($departmentId, $this->departmentIds, true)) {
            $errors['department_id'] = 'Выберите отдел.';
        }
        $data['department_id'] = $departmentId;

        $positionId = (int) ($input['position_id'] ?? 0);
        if (!in_array($positionId, $this->positionIds, true)) {
            $errors['position_id'] = 'Выберите должность.';
        }
        $data['position_id'] = $positionId;

        // Зарплата: целое число рублей
        $salaryRaw = (string) preg_replace('/[\s\x{00A0}]/u', '', $input['salary'] ?? '');
        if (!preg_match('/^\d{1,9}$/', $salaryRaw) || (int) $salaryRaw < 1) {
            $errors['salary'] = 'Укажите зарплату — целое число рублей больше нуля.';
        }
        $data['salary'] = (int) $salaryRaw;

        // Дата приёма
        $hired = $this->parseDate($input['hired_at'] ?? '');
        if ($hired === null) {
            $errors['hired_at'] = 'Укажите корректную дату приёма на работу.';
        } elseif ($birth !== null && $hired < $birth->modify('+' . self::MIN_AGE . ' years')) {
            $errors['hired_at'] = 'Дата приёма не может быть раньше 16-летия сотрудника.';
        }
        $data['hired_at'] = $hired?->format('Y-m-d') ?? '';

        return ['data' => $data, 'errors' => $errors];
    }

    /** Строгий разбор даты в формате YYYY-MM-DD. */
    private function parseDate(string $value): ?DateTimeImmutable
    {
        $value = trim($value);
        $date  = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return ($date && $date->format('Y-m-d') === $value) ? $date : null;
    }
}
