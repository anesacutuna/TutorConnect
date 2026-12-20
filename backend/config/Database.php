<?php

class Database
{
    private static ?PDO $connection = null;

    public static function connect(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $configFile = __DIR__ . '/config.php';
        if (!file_exists($configFile)) {
            throw new RuntimeException(
                'Local database configuration is missing. Copy config.example.php to config.php.'
            );
        }

        $config = require $configFile;
        $dsn = 'mysql:host=' . $config['db_host']
            . ';port=' . $config['db_port']
            . ';dbname=' . $config['db_name']
            . ';charset=utf8mb4';

        self::$connection = new PDO(
            $dsn,
            $config['db_user'],
            $config['db_password'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );

        return self::$connection;
    }
}
