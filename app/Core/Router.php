<?php

namespace App\Core;

/**
 * Roteador de URLs
 */
class Router
{
    protected $routes = [];
    protected $notFoundCallback;
    
    /**
     * Adicionar rota GET
     */
    public function get($uri, $callback)
    {
        $this->addRoute('GET', $uri, $callback);
    }
    
    /**
     * Adicionar rota POST
     */
    public function post($uri, $callback)
    {
        $this->addRoute('POST', $uri, $callback);
    }
    
    /**
     * Adicionar rota (qualquer método)
     */
    protected function addRoute($method, $uri, $callback)
    {
        $uri = trim($uri, '/');
        $this->routes[$method][$uri] = $callback;
    }
    
    /**
     * Definir callback para rota não encontrada
     */
    public function notFound($callback)
    {
        $this->notFoundCallback = $callback;
    }
    
    /**
     * Despachar requisição
     */
    public function dispatch($url)
    {
        $url = trim($url, '/');
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Tentar match exato
        if (isset($this->routes[$method][$url])) {
            return $this->executeCallback($this->routes[$method][$url]);
        }
        
        // Tentar match com parâmetros
        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $route => $callback) {
                $pattern = $this->convertToRegex($route);
                if (preg_match($pattern, $url, $matches)) {
                    array_shift($matches); // Remove o match completo
                    return $this->executeCallback($callback, $matches);
                }
            }
        }
        
        // Rota não encontrada
        if ($this->notFoundCallback) {
            return $this->executeCallback($this->notFoundCallback);
        }
        
        http_response_code(404);
        echo "404 - Página não encontrada";
    }
    
    /**
     * Converter rota para regex
     */
    protected function convertToRegex($route)
    {
        // Substituir {param} por regex
        $route = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_-]+)', $route);
        return '#^' . $route . '$#';
    }
    
    /**
     * Executar callback da rota
     */
    protected function executeCallback($callback, $params = [])
    {
        // Se for string no formato Controller@method
        if (is_string($callback)) {
            list($controller, $method) = explode('@', $callback);
            $controller = "App\\Controllers\\" . $controller;
            
            if (!class_exists($controller)) {
                throw new \Exception("Controller {$controller} not found");
            }
            
            $controllerInstance = new $controller();
            
            if (!method_exists($controllerInstance, $method)) {
                throw new \Exception("Method {$method} not found in {$controller}");
            }
            
            return call_user_func_array([$controllerInstance, $method], $params);
        }
        
        // Se for callable
        if (is_callable($callback)) {
            return call_user_func_array($callback, $params);
        }
        
        throw new \Exception("Invalid route callback");
    }
}
