<?php

class Router
{
    public static function dispatch()
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH);

        // Nếu project chạy theo dạng: http://localhost/pharmacy/public/...
        $base = '/pharmacy/public';
        if (strpos($path, $base) === 0) {
            $path = substr($path, strlen($base));
        }

        $path = trim($path, '/');
        if ($path === '') {
            $path = 'home/index';
        }

        $parts = explode('/', $path);
        $controller = $parts[0] ?? 'home';
        $action = $parts[1] ?? 'index';

        $controllerClass = ucfirst($controller) . 'Controller';
        $controllerFile = __DIR__ . '/../controllers/' . $controllerClass . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(404);
            echo "Controller not found: " . htmlspecialchars($controllerClass);
            exit;
        }

        require_once $controllerFile;

        if (!class_exists($controllerClass)) {
            http_response_code(500);
            echo "Class not found in controller file: " . htmlspecialchars($controllerClass);
            exit;
        }

        $obj = new $controllerClass();

        if (!method_exists($obj, $action)) {
            http_response_code(404);
            echo "Action not found: " . htmlspecialchars($action);
            exit;
        }

        $obj->$action();
    }
}
