<?php
declare(strict_types=1);
final class AuthModuleController
{
    public function __construct(private AuthService $auth) {}
    public function login(): void { $body=pvct_json_body(); if(empty($body['email'])||empty($body['password']))pvct_error('Email and password are required.',422,'VALIDATION_ERROR'); pvct_response($this->auth->login((string)$body['email'],(string)$body['password'],(string)($_SERVER['HTTP_USER_AGENT']??'PVCT client'),pvct_client_ip())); }
    public function refresh(): void { $body=pvct_json_body(); if(empty($body['refresh_token']))pvct_error('refresh_token is required.',422,'VALIDATION_ERROR'); pvct_response($this->auth->refresh((string)$body['refresh_token'],(string)($_SERVER['HTTP_USER_AGENT']??'PVCT client'))); }
    public function me(): void { $token=pvct_bearer_token(); if(!$token)pvct_error('Bearer access token is required.',401,'UNAUTHENTICATED'); pvct_response($this->auth->authenticate($token)); }
    public function logout(): void { $token=pvct_bearer_token(); if(!$token)pvct_error('Bearer access token is required.',401,'UNAUTHENTICATED'); $this->auth->logout($token); pvct_response(['logged_out'=>true]); }
}
class_alias(AuthModuleController::class, 'AuthController');
