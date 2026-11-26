<?php

namespace Model;

use Core\Entity;
use Core\ORM;
use PDO;

class UserModel extends Entity
{
    private PDO $db;
    protected string $table = 'users';
    protected array $writableFields = ['first_name', 'last_name', 'email', 'password'];
    protected array $hiddenFields = ['password'];

    // Load the user's watched-film history when reading the entity.
    private static array $relations = ['has many historiques'];

    public int $id {
        get => (int) parent::__get('id');
    }

    public ?string $created_at {
        get => parent::__get('created_at');
    }

    public ?string $session_token {
        get => parent::__get('session_token');
    }

    public string $first_name {
        get => parent::__get('first_name');
        set {
            parent::__set('first_name', $value);
        }
    }

    public string $last_name {
        get => parent::__get('last_name');
        set {
            parent::__set('last_name', $value);
        }
    }

    public string $email {
        get => parent::__get('email');
        set {
            parent::__set('email', $value);
        }
    }

    public string $password {
        get {
            throw new \LogicException('Password hashes are not readable.');
        }
        set {
            $this->validatePasswordHash($value);
            parent::__set('password', $value);
        }    
    }

    public function __construct(PDO $db, array $fields = [])
    {
        $allowedFields = ['id', 'first_name', 'last_name', 'email', 'password', 'created_at', 'session_token'];

        if (array_diff(array_keys($fields), $allowedFields) !== []) {
            throw new \InvalidArgumentException('Champ utilisateur inconnu.');
        }

        $this->orm = new ORM($db, static::getRelations());

        parent::__construct($fields);
        if (array_key_exists('password', $this->fields)) {
            $this->validatePasswordHash($this->fields['password']);
        }
        $this->db = $db;
    }

    /** Save user fields through the shared Entity persistence. */
    public function save(): int|bool
    {
        return parent::save();
    }

    /** Write-only password hash; reading it is intentionally prohibited. */
    private function validatePasswordHash(mixed $hash): void
    {
        if (!is_string($hash) || password_get_info($hash)['algo'] === null) {
            throw new \InvalidArgumentException('Un hash de mot de passe valide est requis.');
        }
    }

    /**
     * Finds authentication data by email, including the hash for password verification.
     *
     * Do not expose the returned password hash in a response or view.
     *
     * @return array{id: int|string, email: string, password: string}|null
     */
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

    /** Finds public profile fields by id without selecting the password hash. */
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

    /** Returns all public user fields ordered by id, excluding password hashes. */
    public function read_all(): array
    {
        $statement = $this->db->prepare(
            'SELECT id, first_name, last_name, email FROM users ORDER BY id ASC'
        );
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Updates profile fields and optionally replaces the stored password hash. */
    public function update(
        int $id,
        string $firstName,
        string $lastName,
        string $email,
        ?string $passwordHash = null
    ): bool {
        $fields = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
        ];

        if ($passwordHash !== null) {
            $this->validatePasswordHash($passwordHash);
            $fields['password'] = $passwordHash;
        }

        $orm = new ORM($this->db);

        return $orm->update('users', $id, $fields);
    }

    /** Deletes a user by id and reports whether a row was removed. */
    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

}
