<?php
// Cargar configuración global
$appConfig = require_once '../config/app.php';
require_once '../config/database.php';

// Autoloader muy básico para Models, Services y Controllers
spl_autoload_register(function ($class_name) {
    if (strpos($class_name, 'Controller') !== false) {
        $file = '../app/Controllers/' . $class_name . '.php';
    } elseif (strpos($class_name, 'Service') !== false) {
        $file = '../app/Services/' . $class_name . '.php';
    } else {
        $file = '../app/Models/' . $class_name . '.php';
    }

    if (file_exists($file)) {
        require_once $file;
    }
});

// Enrutador Básico
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$url = filter_var($url, FILTER_SANITIZE_URL);
$urlParts = $url ? explode('/', $url) : [];

$controllerName = 'DashboardController'; // Controlador por defecto
$methodName = 'index';                   // Método por defecto
$params = [];

if (!empty($urlParts[0])) {
    $resource = strtolower($urlParts[0]);
    switch ($resource) {
        case 'solicitudes':
            $controllerName = 'SolicitudController';
            break;
        case 'vehiculos':
            $controllerName = 'VehiculoController';
            break;
        case 'asignaciones':
            $controllerName = 'AsignacionController';
            break;
        case 'auth':
            $controllerName = 'AuthController';
            break;
        default:
            $controllerName = ucfirst($resource) . 'Controller';
            break;
    }
    array_shift($urlParts); // Remover el recurso de la URL
}

$controllerFile = '../app/Controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    if (isset($urlParts[0]) && $urlParts[0] !== '') {
        $methodName = strtolower($urlParts[0]);
        array_shift($urlParts);
    }
    
    $params = $urlParts;
    $controller = new $controllerName();
    
    if (method_exists($controller, $methodName)) {
        call_user_func_array([$controller, $methodName], $params);
    } else {
        echo "Error 404: Método '$methodName' no encontrado en '$controllerName'.";
    }
} else {
    echo "Error 404: Controlador '$controllerName' no encontrado.";
}
