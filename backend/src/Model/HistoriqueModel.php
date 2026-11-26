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
    private PDO $db;

    /** Configure history persistence and load its film when reading. */
    public function __construct(PDO $db, array $fields = [])
    {
        $this->db = $db;
        $this->orm = new ORM($db, static::getRelations());
        parent::__construct($fields);
    }

    // Delete only the authenticated user's entry, keeping the film.
    public function deleteForUser(int $id, int $userId): bool
    {
        if ($id <= 0 || $userId <= 0) {
            return false;
        }

        $statement = $this->db->prepare(
            'DELETE FROM historiques WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute(['id' => $id, 'user_id' => $userId]);

        return $statement->rowCount() > 0;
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
