<?php

namespace database\migrations;

use interface\DataBaseProviderInterface;

class ProductsMigration
{
    public function up(DataBaseProviderInterface $provider)
    {
        include_once __DIR__.'/../../config/settings.php';

        $connection = $provider->getConnection();

        $sql = 'CREATE TABLE IF NOT EXISTS products 
            (
                id BIGINT NOT NULL AUTO_INCREMENT,
                name VARCHAR(255) NOT NULL,
                price DECIMAL(8, 2) NOT NULL,
                count BIGINT NOT NULL DEFAULT 0,
                popular TINYINT(1) NOT NULL DEFAULT 0,
                description TEXT,
                photoPath VARCHAR(255) NOT NULL,
                PRIMARY KEY (id)
            )';

        $query = $connection->query($sql);

        if ($query) {
            print_r("Таблица products создана\n");
        } else {
            print_r('Ошибка '.$connection->errorCode()."\n");
        }
    }
}
