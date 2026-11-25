<?php

namespace Model;

use Core\Entity;
use Core\ORM;
use PDO;

class GenreModel extends Entity
{
    protected string $table = 'genres';
    protected array $writableFields = ['name'];

    private static array $relations = ['has many films'];

    /** Configure genre persistence and load its films when reading. */
    public function __construct(PDO $db, array $fields = [])
    {
        $this->orm = new ORM($db, static::getRelations());
        parent::__construct($fields);
    }

    // List genres alphabetically with their configured relations.
    public function findAll(): array
    {
        return $this->orm->find($this->table, ['ORDER BY' => 'name ASC']);
    }

    // Delete this genre; database constraints protect referenced genres.
    public function delete(): bool
    {
        return $this->orm->delete($this->table, (int) $this->id);
    }
}
