<?php

namespace database\migrations;

use interface\DataBaseProviderInterface;

class OrdersMigration
{
    public function up(DataBaseProviderInterface $provider)
    {
        include_once __DIR__.'/../../config/settings.php';

        $connection = $provider->getConnection();

        $sql = 'CREATE TABLE IF NOT EXISTS orders 
            (
                id BIGINT
            )';

        $query = $connection->query($sql);

        if ($query) {
            print_r("Таблица orders создана\n");
        } else {
            print_r('Ошибка '.$connection->errorCode()."\n");
        }
    }
}
