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

    // Read only one user's history, including each referenced film.
    public function findByUserId(int $userId): array
    {
        if ($userId <= 0) {
            throw new \InvalidArgumentException('Identifiant utilisateur invalide.');
        }

        return $this->orm->find($this->table, [
            'WHERE' => ['user_id' => $userId],
            'ORDER BY' => 'id DESC',
        ]);
    }
}
