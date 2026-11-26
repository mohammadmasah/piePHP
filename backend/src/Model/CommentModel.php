<?php

namespace Model;

use Core\Entity;
use Core\ORM;
use PDO;

class CommentModel extends Entity
{
    protected string $table = "comments";
    protected array $writableFields = ["article_id", "content"];

    private static array $relations = [
        "has one article",
    ];

    public function __construct(PDO $db, array $fields = [])
    {
        $this->orm = new ORM($db, static::getRelations());
        parent::__construct($fields);
    }
}
