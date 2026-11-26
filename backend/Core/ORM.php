<?php

namespace Core;

use InvalidArgumentException;
use PDO;

class ORM
{
    private PDO $db;
    private array $relations;

    /**
     * Creates an ORM with a database connection and relation definitions.
     * 
     * Relation definitions are direct-relation strings or pivot descriptors.
     * 
     * @param array<int, string|array<string, string>> $relations
     */

    public function __construct(PDO $db, array $relations = [])
    {
        $this->db = $db;
        $this->relations = $relations;
    }


    /** 
     * Inserts a record into a table.
     * 
     * @param string $table Table receiving the record.
     * @param array<string, mixed> $fields Column values to insert.
     * @return int The inserted record id.
     */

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

    /** 
     * Reads one record by id and loads its configured relations.
     * 
     * @param string $table Table containing the record.
     * @param int $id Record identifier.
     * @return array<string, mixed>|null The record or null when it does not exists.
     */

    public function read(string $table, int $id): ?array
    {
        $this->validateIdentifier($table);

        $statement = $this->db->prepare(
            sprintf(
                "SELECT * FROM `%s`WHERE `id`= :id LIMIT 1",
            $table
            )
        );

        $statement->execute(["id" => $id]);
        $record = $statement->fetch(PDO::FETCH_ASSOC);

        if ($record === false) {
            return null;
        }

        return $this->loadRelations($table, $record);
    }

    /**
     * Loads the configured relations into a fetched database record.
     * 
     * String definitions describe direct relations; array definitions describe pivot relations.
     * 
     * @param string $table Table containing the record.
     * @param array<string, mixed> $record Record whose relations are loaded.
     * @return array<string, mixed> Record with relation results attached.
     */

    public function loadRelations(string $table, array $record): array
    {
        foreach ($this->relations as $relation) {
            if (is_array($relation)) {
                $name = $relation["name"] ?? null;

                if (!is_string($name)) {
                    throw new InvalidArgumentException("Invalid relation definition.");
                }

                $record[$name] = $this->loadManyToMany($relation, $record);
                continue;
            }

            if (
                !is_string($relation)
                || !preg_match("/\A(has many|has one) ([A-Za-z_][A-Za-z0-9_]*)\z/", $relation, $matches)
            )
            {
                throw new InvalidArgumentException("Invalid relation definition.");
            }

            $type = $matches[1];
            $relatedName = $matches[2];
            $relatedOrm = new self($this->db);

            if ($type === "has many") {
                $foreignKey = rtrim($table, "s") . "_id";
                $this->validateIdentifier($foreignKey);

                $record[$relatedName] = $relatedOrm->find($relatedName, [
                    "WHERE" => [$foreignKey => $record["id"]]
                ]);

                continue;
            }

            $foreignKey = $relatedName . "_id";
            $relatedTable = $relatedName . "s";
            $this->validateIdentifier($foreignKey);
            $this->validateIdentifier($relatedTable);

            $relatedId = $record[$foreignKey] ?? null;
            $record[$relatedName] = $relatedId === null
                ? null
                : $relatedOrm->read($relatedTable, (int) $relatedId);
            
        }
        return $record;
    }

    /**
     * Loads related rows by joining through the configured pivot table.
     * 
     * @param array<string, string> $relation Relation metadata containing table and key names.
     * @param array<string, mixed> $record Record used as the source for the pivot lookup.
     * @return list<array<string, mixed>> Related records.
     */
    private function loadManyToMany(array $relation, array $record): array
    {
        $fields = ["name", "table", "pivot", "local_key", "related_key"];

        if (
            ($relation["type"] ?? null) !== "many to many"
            || array_diff($fields, array_keys($relation)) !== []
        ) {
            throw new InvalidArgumentException("Invalid relation definition.");
        }

        foreach ($fields as $field) {
            if (!is_string($relation[$field])) {
                throw new InvalidArgumentException("Invalid relation definition.");
            }

            $this->validateIdentifier($relation[$field]);
        }

        $recordId = (int) ($record["id"] ?? 0);
        if ($recordId <= 0) {
            throw new InvalidArgumentException("Invalid record ID.");
        }

        $sql = sprintf(
            "SELECT related.* FROM `%s`AS related
             INNER JOIN `%s`AS pivot
                ON related.`id`= pivot.`%s`
             WHERE pivot.`%s` = :record_id
             ORDER BY related. `id`ASC",
            $relation["table"],
            $relation["pivot"],
            $relation["related_key"],
            $relation["local_key"]
        );
        $statement = $this->db->prepare($sql);
        $statement->execute(["record_id" => $recordId]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Updates writable columns on an existing record.
     * 
     * @param string $table Table containing the record.
     * @param int $id Record identifier.
     * @param array<string, mixed> $fields Column values to update.
     * @return bool Whether the database reports a changed row.
     */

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

    /**
     * Deletes one record by id.
     * 
     * @param string $table Table containing the record.
     * @param int $id Record identifier.
     * @return bool Whether a row was deleted.
     */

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

    /**
     * Finds records using optional filters, ordering and a row limit.
     * 
     * @param string $table Table to search.
     * @param array<string, mixed> $params Supported keys are WHERE, ORDER BY and LIMIT.
     * @return list<array<string, mixed> Matching records with configured relations loaded.
     */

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

        $records = $statement->fetchAll(PDO::FETCH_ASSOC);

        foreach ($records as $index => $record) {
            $records[$index] = $this->loadRelations($table, $record);
        }

        return $records;
    }


    private function validateIdentifier(string $identifier): void
    {
        if (!preg_match("/\A[A-Za-z_][A-Za-z0-9_]*\z/", $identifier)) {
            throw new InvalidArgumentException("Invalid table or field name.");
        }
    }
}