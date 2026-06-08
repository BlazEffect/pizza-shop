<?php

namespace models;

use interface\ModelsInterface;
use PDO;
use provider\MySQLProvider;

abstract class AbstractModels implements ModelsInterface
{
    protected string $table = '';

    protected $connection;

    public function __construct()
    {
        if ($this->table === '') {
            die();
        }

        $provider = new MySQLProvider();
        $provider->connect();
        $this->connection = $provider->getConnection();
    }

    public function getAll()
    {
        return $this->connection->query('SELECT * FROM '.$this->table)
            ->fetchAll();
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM `$this->table` WHERE id = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function getTable()
    {
        return $this->table;
    }

    protected function getConnection()
    {
        return $this->connection;
    }
}
