<?php
declare(strict_types=1);

function register_api_routes(Router $router, AuthController $auth, PublicController $public, AuthMiddleware $middleware, AdminController $admin, TournamentController $tournaments, ScoringController $scoring): void
{
    $router->get('api/v1/health', function() { pvct_response(['status'=>'ok','database'=>'connected','runtime'=>PHP_VERSION]); });
    $router->post('api/v1/auth/login', fn() => $auth->login());
    $router->post('api/v1/auth/refresh', fn() => $auth->refresh());
    $router->get('api/v1/auth/me', fn() => $auth->me());
    $router->post('api/v1/auth/logout', fn() => $auth->logout());
    $router->get('api/v1/public/dashboard', fn() => $public->dashboard());
    $router->get('api/v1/public/matches', fn() => $public->matches());
    $router->get('api/v1/public/matches/{id}', fn(array $params) => $public->match($params));
    $router->get('api/v1/admin/me', fn() => pvct_response($middleware->user()));
    $router->get('api/v1/admin/overview', fn() => $admin->overview());
    $router->get('api/v1/admin/users', fn() => $admin->users());
    $router->get('api/v1/admin/tournaments', fn() => $admin->tournaments());
    $router->post('api/v1/admin/tournaments', fn() => $tournaments->create());
    $router->get('api/v1/admin/teams', fn() => $admin->teams());
    $router->get('api/v1/admin/matches', fn() => $admin->matches());
    $router->post('api/v1/admin/scoring/deliveries', fn() => $scoring->record());
}
