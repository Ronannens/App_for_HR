-- Схема БД кадрового учёта (SQLite)
-- Принципы:
--   * отделы и должности вынесены в справочники (нужны для фильтров и целостности);
--   * паспорт и телефон хранятся «чистыми» цифрами, маска применяется только при вводе/выводе;
--   * увольнение — это заполненная дата fired_at, строка из таблицы не удаляется.

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS departments (
    id   INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS positions (
    id   INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS employees (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name     TEXT    NOT NULL,
    birth_date    TEXT    NOT NULL
                  CHECK (birth_date GLOB '[0-9][0-9][0-9][0-9]-[0-9][0-9]-[0-9][0-9]'),
    -- серия (4 цифры) + номер (6 цифр) без пробелов: 4510123456
    passport      TEXT    NOT NULL UNIQUE
                  CHECK (length(passport) = 10 AND passport NOT GLOB '*[^0-9]*'),
    -- телефон в формате 7XXXXXXXXXX (11 цифр): 79991234567
    phone         TEXT    NOT NULL
                  CHECK (length(phone) = 11 AND phone NOT GLOB '*[^0-9]*'),
    address       TEXT    NOT NULL,
    department_id INTEGER NOT NULL
                  REFERENCES departments (id) ON UPDATE CASCADE ON DELETE RESTRICT,
    position_id   INTEGER NOT NULL
                  REFERENCES positions (id)   ON UPDATE CASCADE ON DELETE RESTRICT,
    -- зарплата в рублях, целое число
    salary        INTEGER NOT NULL CHECK (salary >= 0),
    hired_at      TEXT    NOT NULL
                  CHECK (hired_at GLOB '[0-9][0-9][0-9][0-9]-[0-9][0-9]-[0-9][0-9]'),
    -- NULL = работает, дата = уволен (редактирование блокируется на уровне приложения)
    fired_at      TEXT    NULL
                  CHECK (fired_at IS NULL OR
                         (fired_at GLOB '[0-9][0-9][0-9][0-9]-[0-9][0-9]-[0-9][0-9]' AND fired_at >= hired_at)),
    created_at    TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at    TEXT    NOT NULL DEFAULT (datetime('now'))
);

CREATE INDEX IF NOT EXISTS idx_employees_full_name  ON employees (full_name);
CREATE INDEX IF NOT EXISTS idx_employees_department ON employees (department_id);
CREATE INDEX IF NOT EXISTS idx_employees_position   ON employees (position_id);
CREATE INDEX IF NOT EXISTS idx_employees_fired_at   ON employees (fired_at);
