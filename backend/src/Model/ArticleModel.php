<?php

namespace Model;

use Core\Entity;
use Core\ORM;
use PDO;

class ArticleModel extends Entity
{
    protected string $table = "articles";
    protected array $writableFields = ["title", "content"];

    private static array $relations = [
        "has many comments",
    ];

    public function __construct(PDO $db, array $fields = [])
    {
        $this->orm = new ORM($db, static::getRelations());
        parent::__construct($fields);
    }
}
