<?php
// Core/Router.php
namespace Core;

class Router {
    private $routes = [];
    
    public function get($uri, $controller) {
        $this->addRoute('GET', $uri, $controller);
    }
    
    public function post($uri, $controller) {
        $this->addRoute('POST', $uri, $controller);
    }
    
    private function addRoute($method, $uri, $controller) {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller
        ];
    }
    
    public function dispatch() {
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        
        // Remove base path from URI
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        $requestUri = str_replace($scriptName, '', $requestUri);
        $requestUri = '/' . trim($requestUri, '/');
        
        foreach ($this->routes as $route) {
            $pattern = $this->convertToRegex($route['uri']);
            
            if ($route['method'] === $requestMethod && preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches);
                return $this->callController($route['controller'], $matches);
            }
        }
        
        // 404 Not Found
        http_response_code(404);
        require_once BASE_PATH . '/views/errors/404.php';
    }
    
    private function convertToRegex($uri) {
        $uri = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_-]+)', $uri);
        return '#^' . $uri . '$#';
    }
    
    private function callController($controller, $params = []) {
        list($class, $method) = explode('@', $controller);
        $class = "Controllers\\$class";
        
        if (class_exists($class)) {
            $controllerInstance = new $class();
            if (method_exists($controllerInstance, $method)) {
                return call_user_func_array([$controllerInstance, $method], $params);
            }
        }
        
        throw new \Exception("Controller or method not found: $controller");
    }
}
