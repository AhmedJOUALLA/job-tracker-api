# Job Tracker API

A REST API built with **Laravel** to track job and internship applications in one place.
Each user can register, log in, and manage **only their own** applications: company, position, status, notes, and more.

> A React front-end consuming this API is planned (see [Roadmap](#roadmap)).

## Why this project?

When you apply to many companies, it is easy to lose track of who you applied to, when, and who answered.
Job Tracker centralizes everything and shows where each application stands:

`applied` → `interview` → `offer` or `rejected`

## Features

- Token-based authentication with **Laravel Sanctum** (register, login, logout)
- Full CRUD for applications
- **Authorization with a Policy**: a user can never read, update, or delete another user's application
- Validation with **Form Requests**
- Consistent JSON responses with **API Resources**
- Filter by status and search by company name
- Statistics endpoint (number of applications per status)
- Database **factories and seeders** for realistic demo data
- **Feature tests** covering authentication, authorization, validation, and CRUD

## Tech stack

| Layer | Technology |
|---|---|
| Framework | Laravel |
| Authentication | Laravel Sanctum |
| Database | SQLite or MySQL |
| Testing | PHPUnit (Feature tests) |
| API testing | Bruno / Postman |

## Getting started

### Requirements

- PHP 8.2 or higher
- Composer
- SQLite or MySQL

### Installation

```bash
git clone https://github.com/AhmedJOUALLA/job-tracker-api.git
cd job-tracker-api

composer install
cp .env.example .env
php artisan key:generate
```

Configure the database in `.env`.

SQLite (simplest):

```env
DB_CONNECTION=sqlite
```

or MySQL:

```env
DB_CONNECTION=mysql
DB_DATABASE=job_tracker
DB_USERNAME=root
DB_PASSWORD=
```

Run the migrations with demo data, then start the server:

```bash
php artisan migrate --seed
php artisan serve
```

The API is now available at `http://localhost:8000/api`.

### Demo account

| Email | Password |
|---|---|
| `test@example.com` | `password` |

The seeder creates this user with 15 sample applications.

## API reference

All requests must include the header `Accept: application/json`.
Protected routes also need `Authorization: Bearer <token>`.

### Authentication

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| POST | `/api/register` | No | Create an account and receive a token |
| POST | `/api/login` | No | Log in and receive a token |
| POST | `/api/logout` | Yes | Revoke the current token |
| GET | `/api/user` | Yes | Get the authenticated user |

### Applications

| Method | Endpoint | Auth | Description |
|---|---|---|---|
| GET | `/api/applications` | Yes | List your applications |
| POST | `/api/applications` | Yes | Create an application |
| GET | `/api/applications/{id}` | Yes | Show one application |
| PUT/PATCH | `/api/applications/{id}` | Yes | Update an application |
| DELETE | `/api/applications/{id}` | Yes | Delete an application |
| GET | `/api/applications/stats` | Yes | Count applications per status |

### Query parameters for `GET /api/applications`

| Parameter | Description | Example |
|---|---|---|
| `status` | Filter by status (`applied`, `interview`, `offer`, `rejected`) | `?status=interview` |
| `search` | Search by company name | `?search=cap` |

Both can be combined: `/api/applications?status=interview&search=cap`

### Application fields

| Field | Type | Required | Notes |
|---|---|---|---|
| `company` | string | Yes | Minimum 2 characters |
| `position` | string | Yes | |
| `status` | string | Yes | One of `applied`, `interview`, `offer`, `rejected` |
| `applied_at` | date | Yes | Format `YYYY-MM-DD` |
| `link` | string | No | Must be a valid URL |
| `notes` | string | No | |

On update (`PUT`/`PATCH`), every field is optional.

### Examples

**Register**

`POST /api/register`

```json
{
  "name": "Ahmed",
  "email": "ahmed@mail.com",
  "password": "12345678",
  "password_confirmation": "12345678"
}
```

Response `201 Created`:

```json
{
  "user": { "id": 1, "name": "Ahmed", "email": "ahmed@mail.com" },
  "token": "1|abcdef..."
}
```

**Create an application**

`POST /api/applications`

```json
{
  "company": "Capgemini",
  "position": "Web developer intern",
  "status": "applied",
  "applied_at": "2026-01-20",
  "link": "https://example.com/job"
}
```

Response `201 Created`:

```json
{
  "data": {
    "id": 1,
    "company": "Capgemini",
    "position": "Web developer intern",
    "status": "applied",
    "applied_at": "2026-01-20T00:00:00.000000Z",
    "link": "https://example.com/job",
    "notes": null,
    "created_at": "2026-01-25T10:30:00.000000Z"
  }
}
```

**Statistics**

`GET /api/applications/stats`

```json
{
  "total": 15,
  "by_status": {
    "applied": 5,
    "interview": 4,
    "offer": 1,
    "rejected": 5
  }
}
```

### HTTP status codes

| Code | Meaning |
|---|---|
| 200 | Success |
| 201 | Resource created |
| 204 | Deleted (no content) |
| 401 | Missing or invalid token |
| 403 | The resource belongs to another user |
| 404 | Resource not found |
| 422 | Validation error |

## Project structure

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── AuthController.php
│   │   └── ApplicationController.php
│   ├── Requests/ApplicationRequest.php
│   └── Resources/ApplicationResource.php
├── Models/
│   ├── User.php
│   └── Application.php
└── Policies/ApplicationPolicy.php
database/
├── factories/ApplicationFactory.php
└── seeders/ApplicationSeeder.php
routes/api.php
tests/Feature/ApplicationTest.php
```

## Security decisions

- `user_id` is never accepted from the client. It is set on the server from the authenticated user.
- Authorization is centralized in `ApplicationPolicy`.
- Login returns the same error message whether the email or the password is wrong.
- Passwords are hashed automatically through the `hashed` cast.

## Running the tests

```bash
php artisan test
```

Tests use an isolated database, so your development data is never touched.

## Roadmap

- [x] REST API with authentication and authorization
- [x] Filters, search, and statistics
- [x] Factories, seeders, and feature tests
- [ ] React front-end (Vite, React Router, Axios)
- [ ] Kanban view with drag and drop
- [ ] Follow-up reminders
- [ ] Deployment

## Author
**Ahmed Joualla**

GitHub: [@AhmedJOUALLA](https://github.com/AhmedJOUALLA)