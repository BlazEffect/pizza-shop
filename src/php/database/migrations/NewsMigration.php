<?php

namespace database\migrations;

use interface\DataBaseProviderInterface;

class NewsMigration
{
    public function up(DataBaseProviderInterface $provider)
    {
        include_once __DIR__.'/../../config/settings.php';

        $connection = $provider->getConnection();

        $sql = 'CREATE TABLE IF NOT EXISTS news 
            (
                id BIGINT NOT NULL AUTO_INCREMENT,
                name VARCHAR(255) NOT NULL,
                description TEXT,
                photoPath VARCHAR(255) NOT NULL,
                PRIMARY KEY (id)
            )';

        $query = $connection->query($sql);

        if ($query) {
            print_r("Таблица orders создана\n");
        } else {
            print_r('Ошибка '.$connection->errorCode()."\n");
        }
    }
}
