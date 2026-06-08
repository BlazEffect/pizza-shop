<?php

session_start();

function loadClass($classname): void
{
    $classname = str_replace("\\", "/", __DIR__.'/'.$classname.".php");
    if (file_exists($classname)) {
        require $classname;
    }
}

spl_autoload_register("loadClass");
