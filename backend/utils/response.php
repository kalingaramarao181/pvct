<?php
declare(strict_types=1);

function pvct_response(mixed $data, int $status = 200, array $meta = []): never
{
    http_response_code($status);
    echo json_encode(['data' => $data, 'meta' => array_merge(['api_version' => 'v1'], $meta)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function pvct_error(string $message, int $status = 400, string $code = 'BAD_REQUEST', array $details = []): never
{
    http_response_code($status);
    echo json_encode(['error' => ['code' => $code, 'message' => $message, 'details' => $details]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
