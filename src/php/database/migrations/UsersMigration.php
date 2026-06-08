<?php

namespace database\migrations;

use interface\DataBaseProviderInterface;

class UsersMigration
{
    public function up(DataBaseProviderInterface $provider)
    {
        include_once __DIR__.'/../../config/settings.php';

        $connection = $provider->getConnection();

        $sql = 'CREATE TABLE IF NOT EXISTS users 
            (
                id BIGINT NOT NULL AUTO_INCREMENT,
                name VARCHAR(255) NOT NULL,
                lastName VARCHAR(255) NOT NULL,
                middleName VARCHAR(255),
                phoneNumber VARCHAR(30) NOT NULL,
                email VARCHAR(255) NOT NULL
                password varchar(255) NOT NULL,
                created_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            )';

        $query = $connection->query($sql);

        if ($query) {
            print_r("Таблица users создана\n");
        } else {
            print_r('Ошибка '.$connection->errorCode()."\n");
        }
    }
}

