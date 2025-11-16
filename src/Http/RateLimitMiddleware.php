<?php
namespace ChatApp\Http;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Psr\Http\Message\ResponseInterface as Response;
use Slim\Psr7\Response as SlimResponse;

class RateLimitMiddleware implements MiddlewareInterface
{
    private int $maxPerMinute;
    private static array $bucket = [];

    public function __construct(int $maxPerMinute = 60)
    {
        $this->maxPerMinute = $maxPerMinute;
    }

    public function process(Request $request, Handler $handler): Response
    {
        $key = $request->getServerParams()['REMOTE_ADDR'] ?? 'anon';
        $window = intdiv(time(), 60);
        $bucketKey = $key . ':' . $window;
        self::$bucket[$bucketKey] = (self::$bucket[$bucketKey] ?? 0) + 1;
        if (self::$bucket[$bucketKey] > $this->maxPerMinute) {
            $response = new SlimResponse(429);
            $response->getBody()->write(json_encode([
                'status' => 'error',
                'message' => 'Rate limit exceeded',
                'errors' => []
            ]));
            return $response->withHeader('Content-Type', 'application/json');
        }
        return $handler->handle($request);
    }
}
