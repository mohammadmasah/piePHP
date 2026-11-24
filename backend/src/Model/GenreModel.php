<?php

namespace Model;

use Core\Entity;
use Core\ORM;
use PDO;

class GenreModel extends Entity
{
    protected string $table = 'genres';
    protected array $writableFields = ['name'];

    /** Configure genre persistence before loading entity fields. */
    public function __construct(PDO $db, array $fields = [])
    {
        $this->orm = new ORM($db);
        parent::__construct($fields);
    }
}
