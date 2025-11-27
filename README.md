# Laravel Hexagonal Taskboard

> Demo REST API that showcases Domain-Driven Design, Hexagonal Architecture, TDD, Docker Compose, and PostgreSQL on top of the latest Laravel release.

## What’s inside

- **Domain layer** with aggregates (`Project`, `Task`), value objects (`ProjectName`, `DueDate`, etc.) and domain events (`TaskCompleted`).
- **Application layer (use-cases)** that coordinates domain logic through explicit DTOs and ports.
- **Infrastructure layer** (Eloquent adapters + domain event bus) and **Interface layer** (HTTP controllers + form requests).
- **TDD-first test suite**: unit tests for domain + application services and feature tests for the HTTP API.
- **Dockerized dev env** (`php-fpm`, `nginx`, `postgres`, optional `queue`) with a ready Postman collection.

## Project layout

```
app/
├── Application/        # Use cases, DTOs, response builders
├── Domain/             # Aggregates, value objects, repository ports, events
├── Infrastructure/     # Eloquent models, mappers, repositories, event bus
├── Interface/Http/     # Controllers, requests, API response helpers
├── Providers/          # IoC bindings for ports -> adapters
bootstrap/app.php       # Adds API routing + domain exception rendering
database/migrations     # Projects/Tasks tables + queue tables
database/seeders        # Sample data (projects with tasks)
docker/                 # php-fpm Dockerfile & nginx config
routes/api.php          # REST endpoints
docs/taskboard.postman_collection.json
tests/
├── Feature/            # HTTP endpoints (projects/tasks)
└── Unit/               # Domain + application service tests
```

## Local environment (Docker)

```bash
cp .env.example .env              # configure secrets if needed
docker compose build              # build PHP-FPM image
docker compose up -d              # start app, db, queue, nginx
docker compose run --rm app composer install   # install deps
docker compose run --rm app php artisan migrate --seed
docker compose run --rm app php artisan test
```

Application: http://localhost:8080
PostgreSQL: `postgres://laravel:secret@localhost:54321/laravel`

## Domain rules captured

1. Project starts in `active` state and cannot be deleted while it has open tasks.
2. Task must have a title, optional description, optional due date that can’t be in the past.
3. Tasks can only be added to active projects, and finishing a task emits a `TaskCompleted` domain event.

## API surface

| Method | Endpoint                         | Description / Use-case                |
|--------|----------------------------------|---------------------------------------|
| POST   | `/api/projects`                  | Create project (`CreateProjectService`) |
| GET    | `/api/projects`                  | List projects with tasks (`ListProjectsService`) |
| GET    | `/api/projects/{id}`             | Show single project                   |
| DELETE | `/api/projects/{id}`             | Delete project (guards open tasks)    |
| POST   | `/api/projects/{id}/tasks`       | Add task to project                   |
| GET    | `/api/projects/{id}/tasks`       | List project tasks                    |
| PATCH  | `/api/tasks/{id}`                | Update task data / status             |

### Curl snippets

```bash
# Create project
curl -X POST http://localhost:8080/api/projects \
  -H "Content-Type: application/json" \
  -d '{"name":"Architecture Refresh"}'

# Create task
curl -X POST http://localhost:8080/api/projects/{projectId}/tasks \
  -H "Content-Type: application/json" \
  -d '{"title":"Write docs","due_date":"2025-12-01"}'

# Complete task
curl -X PATCH http://localhost:8080/api/tasks/{taskId} \
  -H "Content-Type: application/json" \
  -d '{"status":"done"}'
```

Postman collection: `docs/taskboard.postman_collection.json`

## Swagger / OpenAPI UI

```bash
docker compose run --rm app php artisan l5-swagger:generate
```

Docs will be available at `http://localhost:8080/api/documentation`.  
The generator scans controller annotations inside `app/Interface/Http/Controllers`.

## Running tests (TDD workflow)

1. **Domain first** – write unit tests under `tests/Unit/Domain` and implement aggregates/value objects until they pass.
2. **Use-cases** – add tests in `tests/Unit/Application` that rely on in-memory ports.
3. **Interface/Feature layer** – cover endpoints via `tests/Feature`, wiring controllers + adapters.

Command:

```bash
docker compose run --rm app php artisan test
```

## Database artifacts

- `projects` table (`uuid`, `name`, `status`, timestamps, index on `status`)
- `tasks` table (`uuid`, FK to projects, title/description/status/due_date, index)
- Seeds (`database/seeders/DatabaseSeeder.php`) create demo projects + tasks.

Run migrations & seeds:

```bash
docker compose run --rm app php artisan migrate --seed
```

## Notes

- Domain errors bubble up as JSON (`422`) via `bootstrap/app.php`.
- Repositories implement the hexagonal adapters (ports live in `App\Domain\...`).
- Queue worker is preconfigured (`queue` service) and ready for future domain events/async jobs.
