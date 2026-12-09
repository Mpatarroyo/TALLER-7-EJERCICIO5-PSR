<?php

use Controllers\PlataformaController;
use Views\VistaPlataforma;

spl_autoload_register(function (string $class) {
    $path = __DIR__ . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR
        . str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
    require $path;
});

$vista = new VistaPlataforma();
$controller = new PlataformaController($vista);

echo $controller->mostrarPlataforma();