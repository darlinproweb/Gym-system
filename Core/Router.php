<?php
class Router
{
    protected $currentController = 'DashboardController';
    protected $currentMethod = 'index';
    protected $params = [];

    public function __construct()
    {
        $url = $this->getUrl();

        // Control de rutas y sesión
        $isLoggedIn = isset($_SESSION['user_id']);

        // Si no está logueado y no está en la página de login
        if (!$isLoggedIn && (!isset($url[0]) || strtolower($url[0]) !== 'auth')) {
            header('Location: ' . BASE_URL . 'auth/login');
            exit();
        }

        // Determinar controlador
        if (isset($url[0])) {
            $controllerName = ucwords($url[0]) . 'Controller';
            if (file_exists('controllers/' . $controllerName . '.php')) {
                $this->currentController = $controllerName;
                unset($url[0]);
            }
        }

        require_once 'controllers/' . $this->currentController . '.php';
        $this->currentController = new $this->currentController;

        // Determinar método
        if (isset($url[1])) {
            if (method_exists($this->currentController, $url[1])) {
                $this->currentMethod = $url[1];
                unset($url[1]);
            }
        }

        // Obtener parámetros
        $this->params = $url ? array_values($url) : [];
    }

    public function dispatch()
    {
        call_user_func_array([$this->currentController, $this->currentMethod], $this->params);
    }

    public function getUrl()
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
        return [];
    }
}
