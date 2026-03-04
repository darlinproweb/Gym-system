<?php
session_start();

require_once 'config/config.php';
require_once 'config/database.php';
require_once 'Core/Router.php';
require_once 'Core/Controller.php';

// Cargar Modelos base
spl_autoload_register(function ($class_name) {
    if (file_exists('models/' . $class_name . '.php')) {
        require_once 'models/' . $class_name . '.php';
    } else if (file_exists('controllers/' . $class_name . '.php')) {
        require_once 'controllers/' . $class_name . '.php';
    }
});

// Inicializar el router
$router = new Router();
$router->dispatch();
