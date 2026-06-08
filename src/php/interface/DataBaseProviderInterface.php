<?php

namespace interface;

use PDO;

interface DataBaseProviderInterface
{
    public function connect();

    public function getConnection(): PDO;
    public function getName(): string;
}
