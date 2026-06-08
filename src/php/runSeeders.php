<?php

require_once 'autoload.php';

use database\seeders\ProductsSeeder;
use database\seeders\NewsSeeder;
use provider\MySQLProvider;

$mysql = new MySQLProvider();
$mysql->connect();

(new ProductsSeeder())->up($mysql);
(new NewsSeeder())->up($mysql);
