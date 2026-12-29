<?php
declare(strict_types=1);

final class AuthMiddleware
{
    public function __construct(private AuthService $auth) {}
    public function user(): array { $token=pvct_bearer_token(); if (!$token) pvct_error('Bearer access token is required.',401,'UNAUTHENTICATED'); return $this->auth->authenticate($token); }
    public function permission(string $permission): array { $user=$this->user(); $roles=array_column($user['roles'],'slug'); if (!in_array($permission,$user['permissions'],true) && !array_intersect(['super_admin','super-admin','main-admin'],$roles)) pvct_error('You do not have permission for this operation.',403,'FORBIDDEN'); return $user; }
}
