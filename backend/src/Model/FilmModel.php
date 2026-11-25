<?php

namespace Model;

use Core\Entity;
use Core\ORM;
use PDO;

class FilmModel extends Entity
{
    protected string $table = 'films';
    protected array $writableFields = [
        'genre_id', 'title', 'description', 'director', 'duration', 'release_year',
    ];

    private static array $relations = ['has one genre'];

    /** Configure film persistence and load its genre when reading. */
    public function __construct(PDO $db, array $fields = [])
    {
        $this->orm = new ORM($db, static::getRelations());
        parent::__construct($fields);
    }

    // List films alphabetically with their genre.
    public function findAll(): array
    {
        return $this->orm->find($this->table, ['ORDER BY' => 'title ASC']);
    }
}
