<?php

namespace Core;

use PDO;

class Database
{
    private $connection;

    public function __construct()
    {
        $configPath = dirname(__DIR__) . "/config.local.json";

        if (!file_exists($configPath)) {
            throw new \RuntimeException("Local database config not found.");
        }

        $config = json_decode(file_get_contents($configPath), true);

        if (!is_array($config)) {
            throw new \RuntimeException("Local database config is not valid JSON.");
        }
        
        $dsn = "mysql:host={$config["host"]};port={$config["port"]};dbname={$config["database"]};charset=utf8mb4";

        $this->connection = new PDO($dsn, $config["username"], $config["password"], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public function getConnection()
    {
        return $this->connection;
    }
}