<?php

namespace Model;

use Core\Entity;
use Core\ORM;
use PDO;

class FilmModel extends Entity
{
    protected string $table = "films";
    protected array $writableFields = [
        "genre_id",
        "title",
        "description",
        "director",
        "duration",
        "release_year",
    ];

    private static array $relations = [
        "has one genre",
    ];


    public function __construct(PDO $db, array $fields = [])
    {
        $this->orm = new ORM($db, static::getRelations());
        parent::__construct($fields);
    }
  
    public function findAll(): array
    {
        return $this->orm->find($this->table, ['ORDER BY' => 'title ASC']);
    }

    public function delete(): bool
    {
        return $this->orm->delete($this->table, (int) $this->id);
    }
}
