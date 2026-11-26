<?php

namespace Model;

use Core\Entity;
use Core\ORM;
use PDO;

class ArticleModel extends Entity
{
    protected string $table = "articles";
    protected array $writableFields = ["title", "content"];

    /**
     * Defines comment loading and pivot keys for Article-to-Tag lookup.
     * 
     * @var array<int, string|array<string, string>>
     */
    private static array $relations = [
        "has many comments",
        [
            "type" => "many to many",
            "name" => "tags",
            "table" => "tags",
            "pivot" => "articles_tags",
            "local_key" => "article_id",
            "related_key" => "tag_id",
        ],
    ];

    public function __construct(PDO $db, array $fields = [])
    {
        $this->orm = new ORM($db, static::getRelations());
        parent::__construct($fields);
    }
}
