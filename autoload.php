<?php

spl_autoload_register(function ($class) {

    $prefix = 'gestionEtudiant2\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));

    $file = __DIR__
        . '/src/'
        . str_replace('\\', '/', $relativeClass)
        . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});