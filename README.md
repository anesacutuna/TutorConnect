# TutorConnect

TutorConnect is a single-page web application for students to find tutors, request lessons, manage bookings, review completed lessons, and discover learning books.

## Roles
- **Visitor:** browses subjects and tutor profiles and can open login/registration views.
- **Student:** planned role for profile, bookings, and reviews.
- **Admin:** planned role for managing users, subjects, tutor profiles, bookings, and reviews.

The two authenticated roles are `student` and `admin`. Tutor profiles are catalog records managed by administrators, not tutor login accounts.

## Entities and relationships

| Entity | Purpose | Relationship |
|---|---|---|
| `users` | Student and admin accounts | A student can have multiple bookings |
| `subjects` | Learning subjects | One subject can have many tutor profiles |
| `tutor_profiles` | Tutor biography, subject, hourly rate | One profile can have multiple bookings |
| `bookings` | Student lesson requests and status | Belongs to one student and tutor profile; may have one review |
| `reviews` | Rating and comment for a completed booking | Belongs to one booking; at most one per booking |

See [the ERD](docs/ERD.md) and [the SQL schema and sample data](database/tutorconnect.sql).

## Technology and architecture
- Frontend: HTML, CSS, JavaScript, Bootstrap 5; the Books view uses `fetch()` to call the REST API.
- Backend: PHP 8.2+, FlightPHP, PDO, and MySQL.
- Backend flow: route -> service -> DAO -> database.
- OpenAPI documentation is generated from PHP attributes by swagger-php and displayed with Swagger UI.
- External books provider: Open Library Search API. Its public search endpoint does not require an API key; TutorConnect stores its API base URL and timeout settings in local configuration. The service normalizes results, logs failures, and returns a friendly message if Open Library is unavailable.

## Database and local configuration
1. Start MySQL in XAMPP and import `database/tutorconnect.sql` if it is not already imported.
2. Copy `backend/config/config.example.php` to `backend/config/config.php` and use your local MySQL credentials. Never commit `config.php`.
3. From the `backend/` directory run `composer install`. This creates `vendor/` and `composer.lock`; keep `vendor/` out of Git and commit the lock file.
4. If your local `config.php` was created before M3, add the new `open_library_timeout`, `open_library_connect_timeout`, and `open_library_user_agent` values from the example. Keep your existing database credentials and JWT secret.

## Run the application locally
From the project root, start the PHP development server:

```bash
php -S localhost:8000 server.php
```

Then open:
- Frontend: `http://localhost:8000/frontend/`
- REST API health: `http://localhost:8000/api/v1`
- REST API example: `http://localhost:8000/api/v1/subjects`
- Swagger UI: `http://localhost:8000/backend/public/v1/docs/`
- Generated OpenAPI JSON: `http://localhost:8000/backend/public/v1/docs/swagger.php`

The Books view calls `GET /api/v1/books?q=...`. Open Library data is displayed as book cards with title, author, year, and cover when available. If Open Library fails, the API writes details to `backend/logs/error.log` and returns a friendly JSON error; other TutorConnect pages continue to work.

## API routes
The API status endpoint and book search are documented alongside every collection GET, item GET, POST, PUT, PATCH, and DELETE route for `users`, `subjects`, `tutor-profiles`, `bookings`, and `reviews` under `/api/v1/`. POST returns 201; successful reads, updates, and deletes return 200. Validation and missing-record errors are JSON 400 and 404 responses; unexpected failures return a generic JSON 500 response. Authentication and authorization are added in the later authentication milestone.

## Sample data
The SQL file includes local seed users. Their sample password is `Tutor123!`; the seeded emails are `admin@tutorconnect.local`, `amina@student.local`, and `haris@student.local`. Passwords are bcrypt hashes. The M3 API is not yet a finished login interface.

## AI usage documentation
See [AGENTS.md](AGENTS.md) and [docs/AI_LOG.md](docs/AI_LOG.md). Update the AI log at every milestone with actual prompts, use, errors, and corrections.

## Milestone 4
The connected application uses JWT authentication, role and ownership checks, request/error logging, and AJAX management views. See [docs/M4_SETUP.md](docs/M4_SETUP.md) for setup and verification. The Postman collection is in docs/TutorConnect.postman_collection.json.
