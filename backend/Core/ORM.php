<?php

namespace Core;

use InvalidArgumentException;
use PDO;

class ORM
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }


    public function create(string $table, array $fields): int
    {
        if ($fields === []) {
            throw new InvalidArgumentException("Cannot create a record with no fields.");
        }

        $this->validateIdentifier($table);

        $columns = array_keys($fields);
        $placeholders = [];

        foreach ($columns as $column) {
            $this->validateIdentifier($column);
            $placeholders[] = ":" . $column;
        }

        $sql = sprintf(
            "INSERT INTO `%s`(`%s`) VALUES (%s)",
            $table,
            implode("`, `", $columns),
            implode(", ", $placeholders)
        );

        $statement = $this->db->prepare($sql);
        $statement->execute($fields);

        return (int) $this->db->lastInsertId();
    }

    public function read(string $table, int $id): ?array
    {
        $this->validateIdentifier($table);

        $statement = $this->db->prepare(
            sprintf(
                "SELECT * FROM `%s` WHERE `id` = :id LIMIT 1",
                $table
            )
        );

        $statement->execute(["id" => $id,]);

        $record = $statement->fetch(PDO::FETCH_ASSOC);

        return $record === false ? null : $record;
    }

    public function update(string $table, int $id, array $fields): bool
    {
        if ($id <= 0 || $fields === []) {
            return false;
        }

        $this->validateIdentifier($table);

        $assignments = [];
        $parameters = ["id" => $id];

        foreach ($fields as $column => $value) {
            $this->validateIdentifier((string) $column);

            $placeholder = "field_" . count($assignments);
            $assignments[] = sprintf("`%s` = :%s", $column, $placeholder);
            $parameters[$placeholder] = $value;
        }

        $sql = sprintf(
            "UPDATE `%s` SET %s WHERE `id` = :id",
            $table,
            implode(", ", $assignments)
        );

        $statement = $this->db->prepare($sql);
        $statement->execute($parameters);

        return $statement->rowCount() > 0;
    }

    public function delete(string $table, int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        $this->validateIdentifier($table);

        $statement = $this->db->prepare(
            sprintf("DELETE FROM `%s` WHERE `id` = :id", $table)
        );

        $statement->execute([
            "id" => $id,
        ]);

        return $statement->rowCount() > 0;
    }

    public function find(string $table, array $params = []): array
    {
        $this->validateIdentifier($table);

        $where = $params["WHERE"] ?? "1";
        $orderBy = $params["ORDER BY"] ?? "id ASC";
        $limit = $params["LIMIT"] ?? "";

        $conditions = [];
        $values = [];

        if (is_array($where)) {
            foreach ($where as $column => $value) {
                $this->validateIdentifier((string) $column);

                if ($value === null) {
                    $conditions[] = sprintf("`%s` IS NULL", $column);
                    continue;
                }

                if (!is_scalar($value)) {
                    throw new InvalidArgumentException("Filter values must be scalar.");
                }

                $placeholder = "where_" . count($conditions);
                $conditions[] = sprintf("`%s`= :%s", $column, $placeholder);
                $values[$placeholder] = $value;
            }
        } elseif ($where !== "1") {
            throw new InvalidArgumentException('WHERE clause must be an array or "1".');
        }

        $whereSql = $conditions === [] ? "1" : implode(" AND ", $conditions);

        if (
            !is_string($orderBy)
            || !preg_match(
                "/\A([A-Za-z_][A-Za-z0-9_]*)(?:\s+(ASC|DESC))?\z/i",
                $orderBy,
                $matches
            )
        ) {
            throw new InvalidArgumentException("Invalid ORDER BY value.");
        }

        $this->validateIdentifier($matches[1]);
        $direction = strtoupper($matches[2] ?? "ASC");
        $orderSql = sprintf("`%s` %s", $matches[1], $direction);

        $limitSql = "";
        if ($limit !== "" && $limit !== null) {
            if (
                (!is_int($limit) && !(is_string($limit) && ctype_digit($limit)))
                || (int) $limit < 0
            ) {
                throw new InvalidArgumentException("LIMIT must be a non-negative integer.");
            }
            $limitSql = " LIMIT " . (int) $limit;
        }

        $sql = sprintf(
            "SELECT * FROM `%s` WHERE %s ORDER BY %s%s",
            $table,
            $whereSql,
            $orderSql,
            $limitSql
        );

        $statement = $this->db->prepare($sql);
        $statement->execute($values);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }


    private function validateIdentifier(string $identifier): void
    {
        if (!preg_match("/\A[A-Za-z_][A-Za-z0-9_]*\z/", $identifier)) {
            throw new InvalidArgumentException("Invalid table or field name.");
        }
    }
}