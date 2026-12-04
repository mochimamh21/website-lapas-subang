<?php
/**
 * Koneksi database berbasis PDO (singleton).
 * Mendukung MySQL/MariaDB (Hostinger) dan SQLite (uji lokal).
 */

function db_is_sqlite(): bool
{
    return defined('DB_DRIVER') && DB_DRIVER === 'sqlite';
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        if (db_is_sqlite()) {
            $pdo = new PDO('sqlite:' . DB_SQLITE_PATH, null, null, $options);
            $pdo->exec('PRAGMA foreign_keys = ON');
        } else {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                DB_HOST,
                DB_PORT,
                DB_NAME,
                DB_CHARSET
            );
            $options[PDO::ATTR_STRINGIFY_FETCHES] = false;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        }
    } catch (PDOException $e) {
        error_log('[DB] ' . $e->getMessage());
        if (APP_DEBUG) {
            die('Koneksi database gagal: ' . $e->getMessage());
        }
        http_response_code(500);
        die('Maaf, layanan sedang tidak tersedia. Silakan coba beberapa saat lagi.');
    }

    return $pdo;
}

/**
 * Jalankan query dengan parameter terikat.
 */
function db_query(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function db_all(string $sql, array $params = []): array
{
    return db_query($sql, $params)->fetchAll();
}

function db_one(string $sql, array $params = []): ?array
{
    $row = db_query($sql, $params)->fetch();
    return $row === false ? null : $row;
}

function db_value(string $sql, array $params = [])
{
    $value = db_query($sql, $params)->fetchColumn();
    return $value === false ? null : $value;
}

function db_insert(string $table, array $data): int
{
    $columns = array_keys($data);
    $placeholders = array_map(static fn($c) => ':' . $c, $columns);

    $sql = sprintf(
        'INSERT INTO `%s` (%s) VALUES (%s)',
        $table,
        implode(', ', array_map(static fn($c) => '`' . $c . '`', $columns)),
        implode(', ', $placeholders)
    );

    db_query($sql, $data);
    return (int) db()->lastInsertId();
}

function db_update(string $table, array $data, string $where, array $whereParams = []): int
{
    $sets = [];
    foreach (array_keys($data) as $column) {
        $sets[] = '`' . $column . '` = :' . $column;
    }

    $sql = sprintf('UPDATE `%s` SET %s WHERE %s', $table, implode(', ', $sets), $where);
    return db_query($sql, array_merge($data, $whereParams))->rowCount();
}

function db_delete(string $table, string $where, array $params = []): int
{
    return db_query(sprintf('DELETE FROM `%s` WHERE %s', $table, $where), $params)->rowCount();
}

// ---------------------------------------------------------------------
// Alias nama fungsi (dipakai halaman & helper query)
// ---------------------------------------------------------------------
function fetch_all(string $sql, array $params = []): array
{
    return db_all($sql, $params);
}

function fetch_one(string $sql, array $params = []): ?array
{
    return db_one($sql, $params);
}

function fetch_value(string $sql, array $params = [], $default = null)
{
    $value = db_value($sql, $params);
    return $value === null ? $default : $value;
}

function fetch_count(string $sql, array $params = []): int
{
    return (int) db_value($sql, $params);
}

function q(string $sql, array $params = []): PDOStatement
{
    return db_query($sql, $params);
}
