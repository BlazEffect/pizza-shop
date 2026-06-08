<?php

require_once 'autoload.php';

use database\migrations\OrdersMigration;
use database\migrations\ProductsMigration;
use database\migrations\UsersMigration;
use database\migrations\NewsMigration;
use provider\MySQLProvider;

$mysql = new MySQLProvider();
$mysql->connect();

(new UsersMigration())->up($mysql);
(new ProductsMigration())->up($mysql);
(new NewsMigration())->up($mysql);
(new OrdersMigration())->up($mysql);
