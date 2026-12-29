<?php
declare(strict_types=1);

final class Router
{
    private array $routes = [];
    public function add(string $method, string $pattern, callable $handler): void { $this->routes[] = [strtoupper($method), trim($pattern, '/'), $handler]; }
    public function get(string $pattern, callable $handler): void { $this->add('GET', $pattern, $handler); }
    public function post(string $pattern, callable $handler): void { $this->add('POST', $pattern, $handler); }
    public function dispatch(string $method, string $path): void
    {
        $path = trim($path, '/');
        foreach ($this->routes as [$routeMethod, $pattern, $handler]) {
            $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
            if ($routeMethod !== $method || !preg_match('#^' . $regex . '$#', $path, $matches)) continue;
            $params = [];
            foreach ($matches as $key => $value) if (is_string($key)) $params[$key] = $value;
            $handler($params);
            return;
        }
        pvct_error('Route not found.', 404, 'ROUTE_NOT_FOUND');
    }
}
