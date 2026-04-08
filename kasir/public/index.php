<?php
session_start();
require_once '../app/config/Database.php';

// Simple Router
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'auth';
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Security: limit allowed controllers
$allowedControllers = ['auth', 'dashboard', 'produk', 'penjualan', 'user'];
if (!in_array($controller, $allowedControllers)) {
    $controller = 'dashboard';
    $action = 'index';
}

// Map controller names to classes
$controllerName = ucfirst($controller) . 'Controller';
$controllerFile = '../app/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerInstance = new $controllerName();
    
    if (method_exists($controllerInstance, $action)) {
        $controllerInstance->{$action}();
    } else {
        echo "404 - Action Not Found";
    }
} else {
    echo "404 - Controller Not Found";
}
?>
