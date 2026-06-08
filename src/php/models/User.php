<?php

namespace models;

class User extends AbstractModels
{
    protected string $table = 'users';

    public function findByEmail($email)
    {
        $stmt = $this->connection->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function create($data): bool
    {
        $sql = "INSERT INTO users (name, lastName, middleName, phoneNumber, email, password) 
                VALUES (:name, :lastName, :middleName, :phoneNumber, :email, :password)";
        return $this->connection->prepare($sql)->execute([
            ':name'        => $data['name'],
            ':lastName'    => $data['lastName'],
            ':middleName'  => $data['middleName'] ?? null,
            ':phoneNumber' => $data['phoneNumber'],
            ':email'       => $data['email'],
            ':password'    => password_hash($data['password'], PASSWORD_DEFAULT)
        ]);
    }

    public function emailExists($email): bool
    {
        $stmt = $this->connection->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }
}