<?php
// Autodetect base URL for XAMPP
$base_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$base_dir/";

define('BASE_URL', $base_url);
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gym_system');

// Configuración de la aplicación
define('APP_NAME', 'GymPro Admin');
