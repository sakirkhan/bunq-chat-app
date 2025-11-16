# Chat Application

A lightweight restful api based chat application implemented in PHP using the Slim framework and SQLite.

## Features
* Public chat groups – anyone can join
* Users, groups, messages persisted in SQLite
* RESTful JSON API
* Simple migrations & PHPUnit test suite

## Requirements
* PHP 8.1+
* Composer

## Setup
```bash
composer install
php scripts/migrate.php   # create SQLite database (data/chat.db by default)
```

## Running the Server
```bash
composer start   # serves API on http://localhost:8080
```

## Environment Variables
* `CHAT_DB_PATH` – path to SQLite file or `:memory:` for in-memory DB (used by tests)


• Success HTTP codes: 200 (fetch), 201 (create), 204 (no-body actions)  
• Validation errors: 422 with `errors` array.

## Import the postman/postman_collection.json
 You will find all the endpoints there, 
 
 ## Flow

```text
1. Create a user
   POST {{baseUrl}}/users

2. Create a group
   POST {{baseUrl}}/groups

3. Add the user to the specific group
   POST {{baseUrl}}/groups/1/join

4. Send a message in that group
   POST {{baseUrl}}/groups/1/messages

5. Fetch all messages for the group
   GET  {{baseUrl}}/groups/1/messages

6. Poll for new messages after a particular timestamp
   GET  {{baseUrl}}/groups/1/messages?after_time=2025-11-15T15:00:00
```

`{{baseUrl}}` is a Postman variable that defaults to `http://localhost:8080`.

## Incremental Polling
Use one of the optional query parameters:

* `after_time` – return messages with `

## Rate Limiting
All endpoints are protected by a simple per-IP rate limiter implemented in `RateLimitMiddleware`.

* **Default limit:** 60 requests per minute
* **Configuration:** Adjust the number in `public/index.php` when the middleware is registered:

```php
$app->add(new RateLimitMiddleware(60)); // <-- set your own threshold
```

If a client exceeds the limit the server responds with **HTTP 429**:

```json
{
  "status": "error",
  "message": "Rate limit exceeded",
  "errors": []
}
```

When using the Postman collection you can add a small `delay` (e.g. 100 ms) between requests in the runner to avoid hitting the limit unintentionally if you lower the threshold for testing.