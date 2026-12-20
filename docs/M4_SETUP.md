# Milestone 4 setup

## Start locally

1. Use PHP 8.2+ with PDO MySQL, cURL, and mbstring, Composer, and MySQL/MariaDB.
2. Import database/tutorconnect.sql if this is a fresh database. Keep your existing database if already imported.
3. Copy backend/config/config.example.php to backend/config/config.php. Set your database credentials and port. Replace jwt_secret with a private random value of at least 32 characters. Generate one with php -r "echo bin2hex(random_bytes(32)), PHP_EOL;".
4. Run cd backend && composer install. Return to the project root.
5. Run php -S localhost:8000 server.php.
6. Open http://localhost:8000/frontend/. Swagger UI is at http://localhost:8000/backend/public/v1/docs/.

Use the sample accounts from database/tutorconnect.sql if you imported the seed data. Registering through the UI always creates a student. Admin accounts must be provisioned by an existing admin or through the seed data.

## Verify

- Register and log in as a student. Check the dashboard, tutor catalog, booking creation, own bookings, and reviews of completed bookings.
- Log in as an admin in a separate browser profile. Manage users, subjects, tutors, bookings, and reviews.
- In DevTools Network, inspect the JSON payload and Authorization header. Do not share token values.
- Check 401 without a token, 403 for a student on an admin route, 400 for invalid input, and 404 for a missing record.
- Search Learning books. If Open Library is unavailable, the search shows an error while other pages remain usable.
- Inspect backend/logs/info.log and error.log. Logs contain request metadata, never passwords or tokens.
- In Swagger UI use Authorize with the login token for protected endpoints.

## Structure

The existing backend route → service → DAO → PDO structure is retained. Frontend views contain HTML only, services call RestClient, controllers handle the DOM and events, and app.js maps views. RestClient is the only location using $.ajax. JWT is stored in localStorage following the course example. Backend authorization reloads the current account role on protected requests.

## Defense example

Request a lesson → booking controller → BookingService.js → RestClient → POST /api/v1/bookings → AuthMiddleware → BookingRoutes.php → AccessService → BookingService.php → BookingDao.php → SQL → JSON → refreshed bookings. Check the corresponding info.log entry.

## Security

Never commit config.php, vendor/, runtime logs, or real credentials. Use HTTPS and consider HttpOnly cookies for production deployment. The supplied root .htaccess supports Apache with mod_rewrite and AllowOverride enabled. The PHP development server is the recommended course setup.
