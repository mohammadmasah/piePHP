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

    public function create(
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
