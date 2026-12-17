# ProDevs Technical Assessment — Laravel Backend

This Laravel API supports the recruiter application queue for the ProDevs technical assessment.

## Requirements

- PHP 8.2 or newer
- Composer
- SQLite with the PHP SQLite extension enabled or MySQL Server

## Setup

From the `backend` directory:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
```

For macOS/Linux, use `cp .env.example .env` instead of `copy`.

Start the API locally with `php artisan serve`.

Run the automated tests with `php artisan test`.

## API Endpoints

| Method | Endpoint | Route name | Purpose |
| --- | --- | --- | --- |
| `GET` | `/api/roles` | `roles.index` | Fetch all roles |
| `GET` | `/api/roles/{roleId}/applications` | `roles.applications.index` | Fetch applications for a role, optionally filtered by status |
| `PATCH` | `/api/applications/{applicationId}/status` | `applications.status.update` | Shortlist or decline an application |

Supported statuses are `new`, `shortlisted`, and `declined`.

## Technical Decisions

- Application status defaults to `new` in the `Application` model.
- Role and application data use separate `RoleSeeder` and `ApplicationSeeder` classes.
- API responses use `successResponse` and `errorResponse` from `ApiResponseTrait`.
- API exceptions are formatted centrally in `bootstrap/app.php`.
- `RoleResource` and `ApplicationResource` control API response structures.
- Applications can only move from `new` to `shortlisted` or `declined`.