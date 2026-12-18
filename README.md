# ProDevs Technical Assessment

## One-Hour Progress Checkpoint

### Currently working

- Laravel roles and applications API with lowercase status values: `new`, `shortlisted`, and `declined`.
- Separate role and application seeders with Nigerian sample applicant data.
- Grouped named routes, API resources, request validation, and centralized API error responses.
- React role selector, status filter, application queue, decision controls, loading states, and error handling.
- Automated checks for valid persistence, invalid decisions, role scoping, filtering, and missing records.

### Next

- Connect and verify the complete React/Laravel workflow locally.
- Perform final frontend and backend testing.
- Review setup instructions and prepare the final submission notes.

### Delivery considerations

- Core backend and frontend functionality is implemented.
- Authentication, bulk actions, deployment, notifications, and extensive UI polish are outside the assessment scope.
- The remaining risk is limited to final integration verification and environment-specific configuration.

AI-Enabled Full-Stack Product Engineer assessment using React, TypeScript, Laravel, and SQLite.

## Project Structure

```text
backend/   Laravel API
frontend/  React and TypeScript application
```

## Requirements

- PHP 8.2+
- Composer
- Node.js and npm
- SQLite with the PHP SQLite extension enabled

## Environment Setup

### Backend

From `backend`, create the local environment file from the example:

```powershell
cd backend
copy .env.example .env
php artisan key:generate
```

For macOS/Linux, use `cp .env.example .env`.

Do not commit `.env`; it contains local configuration and secrets. The committed `.env.example` is the template reviewers should copy and adjust.

### Frontend

From `frontend`, create the local environment file:

```powershell
copy .env.example .env
```

For macOS/Linux:

```bash
cp .env.example .env
```

Set `VITE_API_URL` to the URL where the Laravel API is running. The default is:

```env
VITE_API_URL=http://127.0.0.1:8000/api
```

If the backend runs on another host or port, replace the value in `frontend/.env` and restart the Vite development server.

## Installation

Install backend dependencies:

```bash
cd backend
composer install
php artisan migrate:fresh --seed
```

Install frontend dependencies:

```bash
cd frontend
npm install
```

## Running the Application

Start the Laravel API in one terminal:

```bash
cd backend
php artisan serve
```

Start the React application in another terminal:

```bash
cd frontend
npm run dev
```

Open the local URL printed by Vite.

## Tests and Checks

Run backend tests:

```bash
cd backend
php artisan test
```

Run frontend checks:

```bash
cd frontend
npm run build
npm run lint
```

## Implemented Functionality

- Fetch all open roles.
- Display applications for the selected role only.
- Filter applications by `new`, `shortlisted`, or `declined` status.
- Update a `new` application to `shortlisted` or `declined`.
- Persist decisions in Laravel and retain the last saved status when a request fails.
- Return consistent API success and error responses.
- Show loading states while roles and applications are being fetched.
- Show clear frontend error messages.
- Use Nigerian sample applicant data.

## API Endpoints

| Method  | Endpoint                                   | Route name                   | Purpose                                               |
| ------- | ------------------------------------------ | ---------------------------- | ----------------------------------------------------- |
| `GET`   | `/api/roles`                               | `roles.index`                | Fetch all roles                                       |
| `GET`   | `/api/roles/{roleId}/applications`         | `roles.applications.index`   | Fetch role applications with optional `status` filter |
| `PATCH` | `/api/applications/{applicationId}/status` | `applications.status.update` | Save a shortlist or decline decision                  |

## Automated Checks

The backend feature tests verify that:

- A valid decision is saved and persists in the database.
- An invalid decision is rejected and the existing record remains unchanged.
- Missing roles and applications return standardized error responses.
- Role scoping and status filtering work correctly.

## Technical Decisions and Assumptions

- Status values are lowercase throughout the API and frontend: `new`, `shortlisted`, and `declined`.
- The default status is owned by the `Application` model.
- Explicit ID lookups are used instead of implicit model binding so missing records can use the shared `errorResponse` format.
- API resources define response structure for roles and applications.
- `ApiResponseTrait` provides shared `successResponse` and `errorResponse` methods.
- API exception formatting is centralized in `backend/bootstrap/app.php`.
- Role and application sample data use separate, repeatable seeders.
- A processed application cannot be changed again because the assessment only requires decisions from `new`.
- Authentication, bulk actions, notifications, deployment, and extensive UI polish are outside the assessment scope.

## Time and Delivery Note

Approximately two hours were spent implementing and verifying the assessment workflow.

Completed:

- Laravel data model, seeders, API endpoints, resources, validation, centralized errors, and tests.
- React role selector, status filter, application queue, decision controls, loading states, error handling, and API integration.
- Setup, testing, and technical-decision documentation.

Unfinished or intentionally out of scope:

- Authentication and authorization.
- Bulk application actions.
- Production deployment.
- Extensive visual design polish.

## AI Tool Usage

AI assistance was used to save time with implementation, testing ideas, and README generation. I reviewed, corrected, and often restructured the generated suggestions to enforce the project’s conventions and requirements.

### Corrections and decisions I enforced

- **Centralized API responses:** Replaced scattered direct JSON responses with a shared `ApiResponseTrait` containing `successResponse` and `errorResponse` methods.
- **PHP enums:** Enforced a PHP `ApplicationStatus` enum so status values are consistent and validated throughout the backend.
- **Model-level defaults:** Kept the default application status on the `Application` model instead of the database migration. This avoids creating another migration when the application default changes.
- **Request classes:** Added a dedicated `UpdateApplicationStatusRequest` for status-update validation instead of keeping validation inside the controller.
- **API resources:** Added `RoleResource` and `ApplicationResource` to control and standardize response structures. These were not part of the initial AI-generated implementation.
- **Single responsibility:** Separated responsibilities across controllers, request classes, resources, models, seeders, and services rather than concentrating logic in one file.
- **Eager loading:** Enforced eager loading of applications with the selected role to keep the role queue query intentional and avoid unnecessary relationship queries.
- **Global exception handling:** Added centralized API exception handling in `bootstrap/app.php` so validation, missing records, and unexpected errors use a consistent response without exposing backend implementation details.
- **Frontend environment configuration:** Added `frontend/.env.example` and configured the frontend API URL through `VITE_API_URL` instead of hard-coding environment-specific configuration.
- **Frontend separation of concerns:** Separated UI components, types, services, hooks, and constants into their own modules. The UI is composed from focused components rather than being kept in one large component.
- **Frontend states:** Added loading states for roles and applications, save states for decisions, and user-facing error handling.

### Verification

The output was verified by:

- Reviewing the implementation against every assessment requirement.
- Running Laravel feature tests and checking database persistence.
- Running the frontend TypeScript build and ESLint.
- Manually checking API response shapes, loading states, validation errors, missing-record behavior, and failed saves.
