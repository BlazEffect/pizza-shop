<?php

namespace interface;

interface ModelsInterface
{
    public function __construct();

    public function getAll();

    public function getById($id);

    public function getTable();
}
