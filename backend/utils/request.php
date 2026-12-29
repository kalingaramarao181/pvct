<?php
declare(strict_types=1);

function pvct_method(): string { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'); }
function pvct_json_body(): array
{
    $raw = file_get_contents('php://input') ?: '';
    if ($raw === '') return [];
    $body = json_decode($raw, true);
    if (!is_array($body)) pvct_error('Request body must be valid JSON.', 422, 'INVALID_JSON');
    return $body;
}
function pvct_bearer_token(): ?string
{
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if ($header === '' && function_exists('getallheaders')) {
        $headers = getallheaders();
        $header = $headers['Authorization'] ?? $headers['authorization'] ?? '';
    }
    if (preg_match('/^Bearer\s+([A-Za-z0-9._~-]+)$/i', $header, $match)) return $match[1];
    return null;
}
function pvct_client_ip(): string { return substr($_SERVER['REMOTE_ADDR'] ?? 'unknown', 0, 45); }
