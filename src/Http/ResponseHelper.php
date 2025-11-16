<?php
namespace ChatApp\Http;

use Psr\Http\Message\ResponseInterface as Response;

class ResponseHelper
{
    public static function success(Response $response, string $message, array $data = [], int $status = 200): Response
    {
        $payload = [
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ];
        $response->getBody()->write(json_encode($payload));
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($status);
    }

    public static function error(Response $response, string $message, array $errors = [], int $status = 400): Response
    {
        $payload = [
            'status' => 'error',
            'message' => $message,
            'errors' => $errors,
        ];
        $response->getBody()->write(json_encode($payload));
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus($status);
    }
}
