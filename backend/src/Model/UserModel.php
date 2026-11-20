<?php

namespace Model;

use Core\Entity;
use Core\ORM;
use PDO;

class UserModel extends Entity
{
    private PDO $db;
    private string $email;
    private string $password;

    public function __construct(PDO $db, array $fields = [])
    {
        $allowedFields = ['id', 'first_name', 'last_name', 'email', 'password', 'created_at', 'session_token'];

        if (array_diff(array_keys($fields), $allowedFields) !== []) {
            throw new \InvalidArgumentException('Champ utilisateur inconnu.');
        }

        if (array_key_exists('id', $fields)) {
            if (!is_int($fields['id']) || $fields['id'] <= 0) {
                throw new \InvalidArgumentException('Identifiant utilisateur invalide.');
            }

            $orm = new ORM($db);
            $fields = $orm->read('users', $fields['id']);

            if ($fields === null) {
                throw new \RuntimeException('Utilisateur introuvable.');
            }
        }

        parent::__construct($fields);
        $this->db = $db;
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->db->prepare(
            "SELECT id, email, password
            FROM users
            WHERE email = :email
            LIMIT 1"
        );
        $statement->execute([
            "email" => $email,
        ]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);
        return $user === false ? null : $user;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->db->prepare(
            "SELECT id, first_name, last_name, email
            FROM users
            WHERE id = :id
            LIMIT 1"
        );
        $statement->execute([
            "id" => $id,
        ]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);
        return $user === false ? null : $user;
    }

    public function read_all(): array
    {
        $statement = $this->db->prepare(
            'SELECT id, first_name, last_name, email FROM users ORDER BY id ASC'
        );
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update(
        int $id,
        string $firstName,
        string $lastName,
        string $email,
        ?string $passwordHash = null
    ): bool {
        $statement = $this->db->prepare(
            'UPDATE users
             SET first_name = :first_name, last_name = :last_name, email = :email,
                 password = COALESCE(:password, password)
             WHERE id = :id'
        );
        $statement->execute([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'password' => $passwordHash,
            'id' => $id,
        ]);

        return $statement->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    public function save(
        string $firstName,
        string $lastName,
        string $email,
        string $passwordHash
    ): int {
        $this->email = $email;
        $this->password = $passwordHash;

        $statement = $this->db->prepare(
            'INSERT INTO users (first_name, last_name, email, password)
             VALUES (:first_name, :last_name, :email, :password)'
        );

        $statement->execute([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $this->email,
            'password' => $this->password,
        ]);

        return (int) $this->db->lastInsertId();
    }
}
