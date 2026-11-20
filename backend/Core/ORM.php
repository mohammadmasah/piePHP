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


    private function validateIdentifier(string $identifier): void
    {
        if (!preg_match("/\A[A-Za-z_][A-Za-z0-9_]*\z/", $identifier)) {
            throw new InvalidArgumentException("Invalid table or field name.");
        }
    }
}