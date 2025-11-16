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

```mermaid
sequenceDiagram
    participant Client
    participant API
    participant DB

    Client->>API: POST /users (username)
    API->>DB: insert user
    API-->>Client: {id, username}

    Client->>API: POST /groups (name)
    API->>DB: insert group
    API-->>Client: {id, name}

    Client->>API: POST /groups/{group_id}/join (user_id)
    API->>DB: insert group_member
    API-->>Client: 204 No Content

    Client->>API: POST /groups/{group_id}/messages (user_id, content)
    API->>DB: insert message
    API-->>Client: {id, ...}

    loop Every N seconds
        Client->>API: GET /groups/{group_id}/messages?after_id=lastId
        API->>DB: select new messages
        API-->>Client: [messages]
    end
```

## Incremental Polling
Use one of the optional query parameters:

* `after_id` – return messages with `