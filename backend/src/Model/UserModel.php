<?php

namespace Model;

use PDO;

class UserModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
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

    public function save(
        string $firstName,
        string $lastName,
        string $email,
        string $passwordHash
    ): int {
        $statement = $this->db->prepare(
            'INSERT INTO users (first_name, last_name, email, password)
             VALUES (:first_name, :last_name, :email, :password)'
        );

        $statement->execute([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'password' => $passwordHash,
        ]);

        return (int) $this->db->lastInsertId();
    }
}
