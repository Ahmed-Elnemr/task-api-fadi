# Task Management API

> A clean, scalable REST API built with **Laravel 12** + **JWT Authentication**.
> Strictly follows SOLID principles with a three-layer architecture (Controller → Service → Repository).

---

## Table of Contents

1. [Tech Stack](#tech-stack)
2. [Setup Instructions](#setup-instructions)
3. [Architecture Explanation](#architecture-explanation)
4. [SOLID & Design Patterns](#solid--design-patterns)
5. [Database Schema](#database-schema)
6. [API Endpoints](#api-endpoints)
7. [Security Practices](#security-practices)
8. [Production Improvements](#production-improvements)

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 12 (PHP 8.2+) |
| Authentication | JWT (`tymon/jwt-auth`) |
| Database | MySQL 8.0+ |
| API Style | RESTful JSON |

---

## Setup Instructions

### Prerequisites

- PHP >= 8.2
- Composer
- MySQL 8.0+

### 1 — Clone & Install

```bash
git clone <repository-url>
cd task-management-api
composer install
```

### 2 — Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=your_password

JWT_SECRET=          # generated in next step
JWT_TTL=60           # access token expiry in minutes
JWT_REFRESH_TTL=20160 # 14 days
```

### 3 — Generate JWT Secret

```bash
php artisan jwt:secret
```

### 4 — Migrate & Seed

```bash
# Run all migrations
php artisan migrate

# Seed: 10 users × 10 tasks each (100 tasks total)
php artisan db:seed
```

Seeded credentials:
| Field | Value |
|---|---|
| Email | `admin@example.com` |
| Password | `password` |

### 5 — Start Server

```bash
php artisan serve
# API available at: http://localhost:8000/api
```

### 6 — Import Postman Collection

Import `task-management-api.postman_collection.json` into Postman.
Set the `base_url` variable to `http://localhost:8000`.
Tokens are saved automatically after login/register via test scripts.

---

## Architecture Explanation

```
HTTP Request
     │
     ▼
┌────────────────┐
│  Controller    │  Route delegation, JSON response shaping
└───────┬────────┘
        │  calls
        ▼
┌────────────────┐
│   Service      │  Business logic, ownership rules, token management
└───────┬────────┘
        │  calls
        ▼
┌────────────────┐
│  Repository    │  Database queries only — zero business logic
└───────┬────────┘
        │  calls
        ▼
┌────────────────┐
│    Model       │  Eloquent ORM, casts, scopes, traits
└────────────────┘
```

### Full Directory Layout

```
app/
├── Enums/
│   └── TaskStatus.php                    # Int-backed enum: 1=pending, 2=in_progress, 3=completed
├── Exceptions/
│   └── Handler.php                       # Centralized JSON error handler for all API exceptions
├── Http/
│   ├── Controllers/
│   │   └── Api/V1/                       # All API controllers versioned under v1
│   │       ├── Auth/
│   │       │   └── AuthController.php    # register, login, refresh, logout
│   │       └── TaskController.php        # statuses, index, store, update, destroy
│   ├── Middleware/
│   │   └── JwtMiddleware.php             # JWT validation → 401, not 500
│   ├── Requests/
│   │   ├── Auth/RegisterRequest.php
│   │   ├── Auth/LoginRequest.php
│   │   ├── Auth/RefreshRequest.php
│   │   └── Task/StoreTaskRequest.php
│   │       └── Task/UpdateTaskRequest.php
│   └── Resources/
│       ├── UserResource.php              # Hides password, tokens
│       └── TaskResource.php              # status → label() text, never int
├── Models/
│   ├── Traits/
│   │   ├── UserRelations.php             # HasMany tasks (isolated)
│   │   └── TaskRelations.php             # BelongsTo user (isolated)
│   ├── User.php                          # JWT impl, refresh token helpers
│   └── Task.php                          # TaskStatus cast, scopes
├── Repositories/
│   ├── Contracts/
│   │   ├── AuthRepositoryInterface.php
│   │   └── TaskRepositoryInterface.php
│   ├── AuthRepository.php
│   └── TaskRepository.php
├── Services/
│   ├── AuthService.php                   # Token issuance, rotation, revocation
│   └── TaskService.php                   # Status label→int conversion, limit capping
├── Providers/
│   └── RepositoryServiceProvider.php     # Binds interfaces → concrete classes
└── Traits/
    └── ApiResponse.php                   # success(), error(), paginated()
database/
├── factories/
│   ├── UserFactory.php
│   └── TaskFactory.php                   # States: pending(), inProgress(), completed()
├── migrations/ (5 files)
└── seeders/
    ├── UserSeeder.php / TaskSeeder.php / DatabaseSeeder.php
routes/api.php                            # v1 prefix + apiResource + statuses
bootstrap/app.php                         # Middleware, providers, exception handler
```

---

## SOLID & Design Patterns

### SOLID Principles

| Principle | Implementation |
|---|---|
| **S**ingle Responsibility | Controller handles HTTP only. Service handles business logic only. Repository handles DB only. |
| **O**pen/Closed | New repository implementations can be swapped without changing services. Services are open for extension, closed for modification. |
| **L**iskov Substitution | `AuthRepository` and `TaskRepository` fully satisfy their interfaces. Any implementation can replace another. |
| **I**nterface Segregation | `AuthRepositoryInterface` and `TaskRepositoryInterface` are small, focused interfaces — not one bloated interface. |
| **D**ependency Inversion | Controllers and Services depend on **interfaces**, not concretes. Binding happens in `RepositoryServiceProvider`. |

### Design Patterns

| Pattern | Where |
|---|---|
| **Repository Pattern** | `AuthRepository`, `TaskRepository` — abstracts DB engine |
| **Service Layer Pattern** | `AuthService`, `TaskService` — isolates business rules |
| **Strategy Pattern** | `TaskStatus` enum — each case encapsulates its own label behavior |
| **Decorator Pattern** | API Resources (`TaskResource`, `UserResource`) — decorates model output |
| **Template Method** | Form Requests — `authorize()` + `rules()` + `failedValidation()` |
| **Trait Composition** | `UserRelations`, `TaskRelations`, `ApiResponse` — reusable behavior injection |

---

## Database Schema

### `users` table

| Column | Type | Constraints | Notes |
|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | |
| `name` | `VARCHAR(255)` | NOT NULL | |
| `email` | `VARCHAR(255)` | NOT NULL, UNIQUE | Login identifier |
| `password` | `VARCHAR(255)` | NOT NULL | bcrypt hashed |
| `refresh_token` | `VARCHAR(64)` | NULLABLE, UNIQUE | SHA-256 hash of plain token |
| `remember_token` | `VARCHAR(100)` | NULLABLE | |
| `created_at` | `TIMESTAMP` | | |
| `updated_at` | `TIMESTAMP` | | |

**Indexes on `users`:**

| Index | Column | Type | Purpose |
|---|---|---|---|
| `PRIMARY` | `id` | Primary | Row identity |
| `users_email_unique` | `email` | Unique | O(log n) login lookup |
| `idx_users_refresh_token` | `refresh_token` | Unique | O(log n) refresh token lookup |

---

### `tasks` table

| Column | Type | Constraints | Notes |
|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | PK, AUTO_INCREMENT | |
| `user_id` | `BIGINT UNSIGNED` | NOT NULL, FK | Cascade delete |
| `title` | `VARCHAR(255)` | NOT NULL | |
| `description` | `TEXT` | NULLABLE | |
| `status` | `TINYINT UNSIGNED` | NOT NULL, DEFAULT 1 | `1`=pending `2`=in_progress `3`=completed |
| `created_at` | `TIMESTAMP` | | |
| `updated_at` | `TIMESTAMP` | | |
| `deleted_at` | `TIMESTAMP` | NULLABLE | Soft-delete tombstone |

**Why integer instead of ENUM string?**
- **1 byte** storage vs variable-length ENUM string
- **Extendable** — new status = new enum case, no `ALTER TABLE`
- **Type-safe** — `TaskStatus` enum handles conversion to text in `TaskResource`

**Indexes on `tasks`:**

| Index | Column(s) | Type | Purpose |
|---|---|---|---|
| `PRIMARY` | `id` | Primary | Row identity |
| `idx_tasks_user_id` | `user_id` | Index | Scope all queries per user |
| `idx_tasks_status` | `status` | Index | Filter by status |
| `idx_tasks_created_at` | `created_at` | Index | Admin date-range queries |
| `idx_tasks_user_status` | `(user_id, status)` | **Composite** | "My tasks by status" — avoids full scan |
| `idx_tasks_user_created_at` | `(user_id, created_at)` | **Composite** | Paginated list, eliminates filesort |

**TaskStatus Enum (integer-backed):**

```php
TaskStatus::Pending    // DB: 1 → API: "pending"
TaskStatus::InProgress // DB: 2 → API: "in_progress"
TaskStatus::Completed  // DB: 3 → API: "completed"
```

**ER Diagram:**

```
┌─────────────────────┐           ┌──────────────────────────────┐
│       users         │           │           tasks              │
├─────────────────────┤           ├──────────────────────────────┤
│ id          PK      │───────────│ id           PK              │
│ name                │  1      * │ user_id      FK → users.id   │
│ email       UNIQUE  │           │ title                        │
│ password            │           │ description  NULL            │
│ refresh_token UNIQ  │           │ status       TINYINT (1/2/3) │
│ created_at          │           │ created_at                   │
│ updated_at          │           │ updated_at                   │
└─────────────────────┘           │ deleted_at   NULL (soft del) │
                                  └──────────────────────────────┘
```

---

## API Endpoints

All responses: `Content-Type: application/json`
Protected routes: `Authorization: Bearer <access_token>`

### Unified Response Structure

**Success:**
```json
{
  "status": true,
  "message": "...",
  "data": { }
}
```

**Error:**
```json
{
  "status": false,
  "message": "...",
  "errors": { }
}
```

**Paginated List:**
```json
{
  "status": true,
  "data": [ ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 100,
    "last_page": 7
  }
}
```

---

### Auth Endpoints

| Method | Endpoint | Auth | Status Codes |
|---|---|---|---|
| `POST` | `/api/v1/auth/register` | ❌ | 201, 422 |
| `POST` | `/api/v1/auth/login` | ❌ | 200, 401, 422 |
| `POST` | `/api/v1/auth/refresh` | ❌ | 200, 401, 422 |
| `POST` | `/api/v1/auth/logout` | ✅ | 200, 401 |

#### Register — Request
```json
{
  "name": "Ahmed Hassan",
  "email": "ahmed@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

#### Login / Register — Response
```json
{
  "status": true,
  "message": "Login successful",
  "data": {
    "user": { "id": 1, "name": "Ahmed Hassan", "email": "ahmed@example.com" },
    "tokens": {
      "access_token": "eyJ...",
      "refresh_token": "64-char-random-string",
      "token_type": "bearer",
      "expires_in": 3600
    }
  }
}
```

---

### Task Endpoints

| Method | Endpoint | Auth | Status Codes | Notes |
|---|---|---|---|---|
| `GET` | `/api/v1/tasks/statuses` | ✅ | 200, 401 | Frontend dropdown options |
| `GET` | `/api/v1/tasks` | ✅ | 200, 401 | Paginated, filterable |
| `POST` | `/api/v1/tasks` | ✅ | 201, 401, 422 | |
| `PATCH` | `/api/v1/tasks/{task}` | ✅ | 200, 401, 404, 422 | Route Model Binding |
| `DELETE` | `/api/v1/tasks/{task}` | ✅ | 200, 401, 404 | Route Model Binding |

#### GET /api/tasks — Query Params

| Param | Type | Default | Description |
|---|---|---|---|
| `page` | int | 1 | Page number |
| `limit` | int | 15 | Items per page (max 100) |
| `status` | string | — | `pending` / `in_progress` / `completed` |

#### Task Object
```json
{
  "id": 1,
  "title": "Build the authentication module",
  "description": "JWT-based auth with refresh tokens",
  "status": "in_progress",
  "created_at": "2024-01-01T00:00:00.000000Z",
  "updated_at": "2024-01-01T01:00:00.000000Z"
}
```

> ⚠️ `status` always returns **text** (`pending`/`in_progress`/`completed`) via `TaskStatus::label()`. Integers are never exposed in the API.

---

## Security Practices

| Practice | Implementation |
|---|---|
| Password hashing | bcrypt, 12 rounds via Laravel `Hashed` cast |
| JWT access tokens | HS256, configurable TTL (default 60 min) |
| Refresh token hashing | SHA-256 stored; raw token never persisted |
| Token rotation | Each `/refresh` invalidates the previous refresh token |
| Authorization | Every task endpoint enforces `user_id === auth()->id()` |
| Input validation | Form Request classes; 422 with structured errors |
| SQL injection | Eloquent parameterized queries only |
| Soft Deletes | Tasks are never hard-deleted |
| Error exposure | Debug messages only shown in non-production environments |

---

## Production Improvements

1. **Rate Limiting** — `throttle:60,1` on auth routes; Redis-backed throttle for distributed deployments.
2. **Redis Token Blacklist** — JWT blacklist with TTL to prevent token reuse after logout.
3. **HTTPS Enforcement** — Force TLS at the load balancer; mark cookies `Secure`.
4. **Laravel Octane** — Persistent processes via Swoole for 10x throughput increase.
5. **Queue Workers** — Move email/audit logging to background jobs (Laravel Horizon).
6. **Full-Text Search** — `FULLTEXT INDEX` on `title + description` or Meilisearch for search endpoint.
7. **Observability** — Sentry (errors), Prometheus + Grafana (metrics), JSON structured logging.
8. **API Versioning** — `/api/v1/` prefix to support non-breaking API evolution.
9. **Automated Testing** — PHPUnit/Pest feature tests per endpoint; target > 90% coverage in CI.
10. **Docker + CI/CD** — `docker-compose.yml` + GitHub Actions pipeline (lint → test → build → deploy).
