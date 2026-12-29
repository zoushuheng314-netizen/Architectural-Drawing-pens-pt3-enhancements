<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'core/controller.php';
require_once 'core/database.php';
require_once 'core/identifier.php';

if (isset($_GET['url'])) {
    $url = explode('/', rtrim($_GET['url'], '/'));
} else {
    $url = array();
}

$controllerName = !empty($url[0]) ? $url[0] : '';
$method = isset($url[1]) ? $url[1] : 'index';
$params = array_slice($url, 2);

// 全局未登录拦截：除 authcontroller 外，任何页面都必须登录后才能访问
if (strtolower($controllerName) !== 'authcontroller' && empty($_SESSION['user'])) {
    header('Location: ' . BASE_URL . 'authcontroller/login');
    exit;
}

if (!empty($controllerName)) {
    $controllerFile = "controllers/$controllerName.php";
} else {
    require_once 'views/home.php';
    exit;
}

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    if (method_exists($controller, $method)) {
        call_user_func_array([$controller, $method], $params);
    } else {
        http_response_code(404);
        echo "Method not found!";
    }
} else {
    http_response_code(404);
    echo "Controller not found!";
}
?>