<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;
use ChatApp\Repository\UserRepository;
use ChatApp\Repository\GroupRepository;
use ChatApp\Repository\MessageRepository;
use ChatApp\Http\ResponseHelper;

return function (App $app): void {
    // Healthcheck
    $app->get('/ping', function (Request $request, Response $response) {
        $response->getBody()->write(json_encode(['pong' => true]));
        return $response->withHeader('Content-Type', 'application/json');
    });

    // Create user
    $app->post('/users', function (Request $request, Response $response) {
        $data = $request->getParsedBody();
        $username = trim($data['username'] ?? '');
        if ($username === '') {
            return ResponseHelper::error($response, 'Username is required', [], 422);
        }
        $repo = new UserRepository();
        $id = $repo->create($username);
        return ResponseHelper::success($response, 'User created', ['id' => $id, 'username' => $username], 201);
    });

    // List groups
    $app->get('/groups', function (Request $request, Response $response) {
        $repo = new GroupRepository();
        $groups = $repo->all();
        return ResponseHelper::success($response, 'Groups fetched', $groups);
    });

    // Create group
    $app->post('/groups', function (Request $request, Response $response) {
        $data = $request->getParsedBody();
        $name = trim($data['name'] ?? '');
        if ($name === '') {
            return ResponseHelper::error($response, 'Group name is required', [], 422);
        }
        $repo = new GroupRepository();
        $id = $repo->create($name);
        return ResponseHelper::success($response, 'Group created', ['id' => $id, 'name' => $name], 201);
    });

    // Join group
    $app->post('/groups/{group_id}/join', function (Request $request, Response $response, array $args) {
        $groupId = (int)$args['group_id'];
        $data = $request->getParsedBody();
        $userId = (int)($data['user_id'] ?? 0);
        if ($userId <= 0) {
            return ResponseHelper::error($response, 'user_id is required', [], 422);
        }
        $repo = new GroupRepository();
        $repo->addMember($groupId, $userId);
        return ResponseHelper::success($response, 'Joined group', ['group_id' => $groupId, 'user_id' => $userId]);
    });

    // Send message
    $app->post('/groups/{group_id}/messages', function (Request $request, Response $response, array $args) {
        $groupId = (int)$args['group_id'];
        $data = $request->getParsedBody();
        $userId = (int)($data['user_id'] ?? 0);
        $content = trim($data['content'] ?? '');
        if ($userId <= 0 || $content === '') {
            return ResponseHelper::error($response, 'user_id and content are required', [], 422);
        }
        $repo = new MessageRepository();
        $id = $repo->create($groupId, $userId, $content);
        $message = $repo->get($id);
        return ResponseHelper::success($response, 'Message created', $message, 201);
    });

    // List messages
    $app->get('/groups/{group_id}/messages', function (Request $request, Response $response, array $args) {
        $groupId = (int)$args['group_id'];
        $afterId = (int)($request->getQueryParams()['after_id'] ?? 0);
        $afterTime = $request->getQueryParams()['after_time'] ?? null;
        $repo = new MessageRepository();
        if ($afterId > 0) {
            $messages = $repo->listByGroupAfterId($groupId, $afterId);
        } elseif ($afterTime) {
            $messages = $repo->listByGroupAfterTime($groupId, $afterTime);
        } else {
            $messages = $repo->listByGroup($groupId);
        }
        return ResponseHelper::success($response, 'Messages fetched', $messages);
    });
};
