<?php
/**
 * ===========================================================
 *  FRONT CONTROLLER (MVC ROUTER)
 *  Every request enters through this single file.
 *  URL pattern:  index.php?url=controller/action/param
 *  Example:      index.php?url=auth/login
 *                index.php?url=donor/dashboard
 * ===========================================================
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../core/Controller.php';

// ----- Auto-load Models & Controllers -----
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../models/' . $class . '.php',
        __DIR__ . '/../controllers/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// ----- "Remember Me" auto-login via cookie (runs before routing) -----
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
    $userModel = new User();
    $user = $userModel->findByRememberToken($_COOKIE['remember_token']);
    if ($user) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
    }
}

// ----- Parse the requested route -----
$url = isset($_GET['url']) ? trim($_GET['url'], '/') : 'auth/dashboard';
$segments = explode('/', $url);

$controllerName = ucfirst($segments[0] ?? 'auth') . 'Controller';
$action         = $segments[1] ?? 'index';
$param          = $segments[2] ?? null;

if (!class_exists($controllerName)) {
    http_response_code(404);
    die("404 - Controller '{$controllerName}' not found.");
}

$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    http_response_code(404);
    die("404 - Action '{$action}' not found in {$controllerName}.");
}

// Dispatch to the controller action (MVC in action!)
echo $controller->$action($param);
