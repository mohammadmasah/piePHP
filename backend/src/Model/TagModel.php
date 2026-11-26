<?php

namespace Model;

use Core\Entity;
use Core\ORM;
use PDO;

class TagModel extends Entity
{
    protected string $table = "tags";
    protected array $writableFields = ["name"];

    /**
     * Defines the reverse pivot lookup from a tag to its articles.
     * 
     * @var array<int, array<string, string>>
     */
    private static array $relations = [
        [
            "type" => "many to many",
            "name" => "articles",
            "table" => "articles",
            "pivot" => "articles_tags",
            "local_key" => "tag_id",
            "related_key" => "article_id",
        ],
    ];

    public function __construct(PDO $db, array $fields = [])
    {
        $this->orm = new ORM($db, static::getRelations());
        parent::__construct($fields);
    }
}
