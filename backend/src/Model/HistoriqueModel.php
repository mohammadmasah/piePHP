<?php

namespace Model;

use Core\Entity;
use Core\ORM;
use PDO;

class HistoriqueModel extends Entity
{
    protected string $table = 'historiques';
    protected array $writableFields = ['user_id', 'film_id', 'watched_at'];

    private static array $relations = ['has one film'];

    /** Configure history persistence and load its film when reading. */
    public function __construct(PDO $db, array $fields = [])
    {
        $this->orm = new ORM($db, static::getRelations());
        parent::__construct($fields);
    }
}
