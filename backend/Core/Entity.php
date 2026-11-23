<?php

namespace Core;

class Entity
{
    protected array $fields;
    protected ORM $orm;
    protected string $table;
    protected array $writableFields = [];
    protected array $hiddenFields = [];

    /**
     * Initializes an entity from fields or loads it when a positive id is supplied.
     * 
     * @param array<string, mixed> $fields Initial values or an id used to load a record.
     */

    public function __construct(array $fields = [])
    {
        if (array_key_exists('id', $fields)) {
            if (!is_int($fields['id']) || $fields['id'] <= 0) {
                throw new \InvalidArgumentException('Identifiant invalide.');
            }

            $fields = $this->orm->read($this->table, $fields['id']);

            if ($fields === null) {
                throw new \RuntimeException('Enregistrement introuvable.');
            }
        }

        $this->fields = $fields;
    }

    /**
     * Reads relation metadata declared by the concrete Entity subclass.
     * 
     * @return array<int, string|array<string, string>> Relation definitions for its ORM.
     */

    public static function getRelations(): array
    {
        $modelClass = new \ReflectionClass(static::class);

        if (!$modelClass->hasProperty("relations")) {
            return [];
        }

        $relations = $modelClass->getProperty("relations");
        $relations->setAccessible(true);
        return $relations->getValue();
    }

    /**
     * Reads a stored field unless it is unknown or marked as hidden.
     * 
     * @throws \InvalidArgumentException When the field is unknown or hidden.
     */

    public function __get(string $name): mixed
    {
        if (!array_key_exists($name, $this->fields)) {
            throw new \InvalidArgumentException('Champ inconnu : ' . $name);
        }

        if (in_array($name, $this->hiddenFields, true)) {
            throw new \InvalidArgumentException("Field is not readable: " . $name);
        }

        return $this->fields[$name];
    }

    /**
     * Updates an existing non-id field in memory.
     * 
     * @throws \InvalidArgumentException When the field is unknown or is the record id.
     */

    public function __set(string $name, mixed $value): void
    {
        if (!array_key_exists($name, $this->fields) || $name === 'id') {
            throw new \InvalidArgumentException('Champ non modifiable : ' . $name);
        }

        $this->fields[$name] = $value;
    }

    /**
     * Persists writable fields by inserting a new record or updating an existing one.
     * 
     * @return int|bool New record id or whether an existing record was changed.
     */

    public function save(): int|bool
    {
        $fields = array_intersect_key($this->fields, array_flip($this->writableFields));

        if (isset($this->fields['id'])) {
            return $this->orm->update($this->table, (int) $this->fields['id'], $fields);
        }

        $id = $this->orm->create($this->table, $fields);
        $this->fields['id'] = $id;

        return $id;
    }
}
