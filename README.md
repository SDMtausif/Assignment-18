# Login, Registration & Dashboard API

Laravel API project implementing registration, login, authenticated user profile operations, and centralized JSON responses with global API exception handling.

## Requirements
- PHP 8.3+
- Composer
- MySQL 8+ or SQLite
- Node.js and npm (only if you use the bundled frontend assets)

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure database values in `.env`, then run:
```bash
php artisan migrate
php artisan serve
```

## API endpoints

Base URL: `/api/v1`

| Method | Endpoint | Auth | Purpose |
|---|---|---|---|
| POST | `/register` | No | Create an account |
| POST | `/login` | No | Authenticate and receive a Sanctum token |
| POST | `/logout` | Yes | Revoke the current access token |
| GET | `/user` | Yes | Retrieve authenticated user |
| PUT/PATCH | `/user/update` | Yes | Update name and email |
| PUT/POST | `/user/change-password` | Yes | Change password |

### Example registration
```json
{
  "name": "Example User",
  "email": "user@example.com",
  "password": "Password123!",
  "password_confirmation": "Password123!"
}
```

### Example login
```json
{
  "email": "user@example.com",
  "password": "Password123!"
}
```

Send the returned token on protected requests:
`Authorization: Bearer YOUR_TOKEN`

## Standard JSON response

Every API response uses this envelope:

**Success**
```json
{
  "success": true,
  "message": "Request successful",
  "data": {},
  "errors": {}
}
```

**Failure**
```json
{
  "success": false,
  "message": "The given data was invalid.",
  "data": null,
  "errors": {
    "email": ["The email field is required."]
  }
}
```

HTTP status codes are meaningful: `201` created, `200` success, `401` unauthenticated, `403` forbidden, `404` not found, `422` validation failure, `429` throttled, and `500` server/database failure.

## Global exception handling

`bootstrap/app.php` configures JSON rendering for API requests and maps validation, authentication, authorization, missing-model/route, HTTP, database-query, and unexpected exceptions to the common response envelope. Unexpected and database exceptions are reported to Laravel's configured logger. Internal SQL details and stack traces are not exposed to API clients.

## Tests
```bash
php artisan test
```

Feature tests cover successful registration, validation failures, invalid credentials, unauthenticated access, and authenticated user retrieval.
# Assignment-18
