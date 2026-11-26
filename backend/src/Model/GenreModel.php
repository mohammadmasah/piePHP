<?php

namespace Model;

use Core\Entity;
use Core\ORM;
use PDO;

class GenreModel extends Entity
{
    protected string $table = "genres";
    protected array $writableFields = ["name"];

    private static array $relations = [
        "has many films",
    ];

    public function __construct(PDO $db, array $fields = [])
    {
        $this->orm = new ORM($db, static::getRelations());
        parent::__construct($fields);
    }

    public function findAll(): array
    {
        return $this->orm->find($this->table, [
            "ORDER BY" => "name ASC",
        ]);
    }
}
