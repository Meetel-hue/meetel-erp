<?php

namespace App\Core;

use PDO;

abstract class Model
{
    protected static string $table = '';
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public static function query(): PDO
    {
        return Database::connection();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM ' . static::$table . ' WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function all(string $orderBy = 'id DESC'): array
    {
        $stmt = Database::connection()->query('SELECT * FROM ' . static::$table . ' ORDER BY ' . $orderBy);
        return $stmt->fetchAll();
    }

    public static function where(array $conditions, string $orderBy = 'id DESC'): array
    {
        [$sql, $params] = static::buildWhere($conditions);
        $stmt = Database::connection()->prepare('SELECT * FROM ' . static::$table . " $sql ORDER BY $orderBy");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function whereFirst(array $conditions): ?array
    {
        $rows = static::where($conditions);
        return $rows[0] ?? null;
    }

    protected static function buildWhere(array $conditions): array
    {
        if (empty($conditions)) {
            return ['', []];
        }
        $parts = [];
        $params = [];
        foreach ($conditions as $col => $val) {
            $parts[] = "$col = ?";
            $params[] = $val;
        }
        return ['WHERE ' . implode(' AND ', $parts), $params];
    }

    public static function insert(array $data): int
    {
        $cols = array_keys($data);
        $placeholders = implode(',', array_fill(0, count($cols), '?'));
        $sql = 'INSERT INTO ' . static::$table . ' (' . implode(',', $cols) . ") VALUES ($placeholders)";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(array_values($data));
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($data)));
        $sql = 'UPDATE ' . static::$table . " SET $set WHERE id = ?";
        $stmt = Database::connection()->prepare($sql);
        return $stmt->execute([...array_values($data), $id]);
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::connection()->prepare('DELETE FROM ' . static::$table . ' WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function count(array $conditions = []): int
    {
        [$sql, $params] = static::buildWhere($conditions);
        $stmt = Database::connection()->prepare('SELECT COUNT(*) c FROM ' . static::$table . " $sql");
        $stmt->execute($params);
        return (int) $stmt->fetch()['c'];
    }

    public static function raw(string $sql, array $params = []): array
    {
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function rawOne(string $sql, array $params = []): ?array
    {
        $rows = static::raw($sql, $params);
        return $rows[0] ?? null;
    }
}
