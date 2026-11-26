<?php

namespace Core;

use PDO;

class Database
{
    /**
     * Creates a PDO connection using the supplied MySQL configuration.
     * 
     * @param array {host: string, port: int, database: string, username: string, password: string} $config
     * @return PDO Connection configured for exceptions, associative fetches and native prepared statements.
     */
    public static function connect(array $config): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $config['host'],
            $config['port'],
            $config['database']
        );

        return new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
