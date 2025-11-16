<?php
require __DIR__ . '/../vendor/autoload.php';

use Slim\Factory\AppFactory;
use ChatApp\Http\RateLimitMiddleware;

$app = AppFactory::create();
$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
$errorMiddleware = $app->addErrorMiddleware(true, true, true);
$app->add(new RateLimitMiddleware(60));

(require __DIR__ . '/../src/routes.php')($app);

$app->run();
