<?php
use PHPUnit\Framework\TestCase;
use Slim\Factory\AppFactory;
use Slim\Psr7\Factory\ServerRequestFactory;
use Slim\Psr7\Factory\StreamFactory;
use ChatApp\Database\Connection;

class ChatApiTest extends TestCase
{
    private \Slim\App $app;

    protected function setUp(): void
    {
        // Use in-memory SQLite for tests
        putenv('CHAT_DB_PATH=:memory:');
        $this->app = AppFactory::create();
        $this->app->addBodyParsingMiddleware();
        (require __DIR__ . '/../src/routes.php')($this->app);

        // Run migrations in-memory
        $pdo = Connection::get();
        $queries = [
            'CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT UNIQUE NOT NULL)',
            'CREATE TABLE IF NOT EXISTS groups (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL)',
            'CREATE TABLE IF NOT EXISTS group_members (user_id INTEGER, group_id INTEGER, PRIMARY KEY (user_id, group_id))',
            'CREATE TABLE IF NOT EXISTS messages (id INTEGER PRIMARY KEY AUTOINCREMENT, group_id INTEGER, user_id INTEGER, content TEXT NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)'
        ];
        foreach ($queries as $sql) {
            $pdo->exec($sql);
        }
    }

    private function jsonRequest(string $method, string $uri, array $data = [])
    {
        $requestFactory = new ServerRequestFactory();
        $streamFactory = new StreamFactory();
        $body = $streamFactory->createStream(json_encode($data));
        $request = $requestFactory->createServerRequest($method, $uri)
            ->withHeader('Content-Type', 'application/json')
            ->withBody($body);
        return $this->app->handle($request);
    }

    public function testFullFlow(): void
    {
        // Create user
        $res = $this->jsonRequest('POST', '/users', ['username' => 'alice']);
        $this->assertSame(200, $res->getStatusCode());
        $user = json_decode((string)$res->getBody(), true);
        $this->assertArrayHasKey('id', $user);
        $userId = $user['id'];

        // Create group
        $res = $this->jsonRequest('POST', '/groups', ['name' => 'general']);
        $groupId = json_decode((string)$res->getBody(), true)['id'];

        // Join group
        $res = $this->jsonRequest('POST', "/groups/{$groupId}/join", ['user_id' => $userId]);
        $this->assertSame(204, $res->getStatusCode());

        // Send message
        $res = $this->jsonRequest('POST', "/groups/{$groupId}/messages", [
            'user_id' => $userId,
            'content' => 'Hello world'
        ]);
        $this->assertSame(200, $res->getStatusCode());

        // List messages
        $res = $this->jsonRequest('GET', "/groups/{$groupId}/messages");
        $messages = json_decode((string)$res->getBody(), true);
        $this->assertCount(1, $messages);
        $this->assertSame('Hello world', $messages[0]['content']);
    }
}
