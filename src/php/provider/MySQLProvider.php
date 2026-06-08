<?php

namespace provider;

use interface\DataBaseProviderInterface;

use Mysqli;
use PDO;
use PDOException;

class MySQLProvider implements DataBaseProviderInterface
{
    private PDO $connect;

    public function connect()
    {
        include_once __DIR__ . '/../config/settings.php';

        $dsn = 'mysql:host=' . $settings['db_host'] . ';dbname=' . $settings['db_database'] . ';charset=utf8';
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        try {
            $this->connect = new PDO($dsn, $settings['db_user'], $settings['db_password'], $options);
        } catch (PDOException $e) {
            printf("Соединение не удалось: %s\n", $this->connect->errorCode());
            exit();
        }
    }

    public function getConnection(): PDO
    {
        return $this->connect;
    }

    public function getName(): string
    {
        return 'MySQL';
    }
}
