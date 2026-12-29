<?php
declare(strict_types=1);
require_once __DIR__ . '/controller.php';
$controller = new AuthController($GLOBALS['pvctAuthService']);
$route = trim($GLOBALS['pvctRoute'] ?? '', '/'); $method = pvct_method();
if ($method === 'POST' && $route === 'auth/login') { $controller->login(); }
if ($method === 'POST' && $route === 'auth/refresh') { $controller->refresh(); }
if ($method === 'POST' && $route === 'auth/logout') { $controller->logout(); }
if ($method === 'GET' && $route === 'auth/me') { $controller->me(); }
pvct_error('Auth route not found.',404,'ROUTE_NOT_FOUND');
