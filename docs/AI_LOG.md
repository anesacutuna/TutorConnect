# AI Log

## Milestone 1

### AI tools and tasks
- ChatGPT/Codex was used to map the project requirements to the M1 scaffold, draft the static SPA, ERD, and project documentation.
- Main prompt: “Can you give me this structure as a ZIP with finished code that meets the Milestone 1 requirements?”

### AI errors noticed and corrected
1. AI initially advised cloning/opening the prior folder, while the student wanted a separate new folder connected to the existing GitHub repository. The student clarified the workflow; work continued in one local project folder.
2. AI advised adding `origin` after it had already been added. The terminal returned `remote origin already exists`; the existing remote was kept.

## Milestone 2

### AI tools and tasks
- ChatGPT/Codex was used to prepare the MySQL schema and sample data, PDO connection, BaseDao, five entity DAOs, and setup documentation.
- Main prompt: “Build Milestone 2 on the existing structure and provide the complete updated project to copy into the main folder.”

### AI errors noticed and corrected
1. The first M2 `UserDao::add()` implementation repeated a lookup after `BaseDao::add()` had already returned the created user. The DAO run showed `UserDao::add(): Return value must be of type array, null returned`. The method was corrected to return `parent::add($data)` directly.
2. AI initially inspected an older archive containing separate milestone snapshots, which did not match the agreed single project folder. The package was rebuilt as one project root for the same local folder.

### Local verification
- On 2026-11-22, ran `php rest/dao/my_tests.php` from `backend/`.
- The output confirmed the example's create/read/update/delete flow, related booking/review reads, and successful removal of temporary rows.
- The SQL was imported and local `config.php` was created from the example.

## Milestone 3

### AI tools and tasks
- ChatGPT/Codex was used to create the services, FlightPHP CRUD routes, OpenAPI/Swagger documentation, and Open Library search feature.
- Main prompt: “Upgrade the existing project structure for Milestone 3 and prepare the complete project in the same folder structure.”

### AI errors identified and corrected
1. The AI used `OpenApi\Generator::scan()`, but the installed swagger-php version does not support that method. The Swagger error revealed the issue; the call was replaced with `(new OpenApi\Generator())->generate([__DIR__])`.
2. The AI did not add `backend/public/v1/docs/` to Composer's classmap, so swagger-php reported “Skipping unknown” for the OpenAPI classes. The path was added to `composer.json`, and the autoloader was refreshed with `composer dump-autoload`.
3. The AI first suggested a `flight.base_url` setting that did not fix the API path issue. The 404 response for `/api/v1` revealed the problem; `$_SERVER['SCRIPT_NAME'] = '/index.php'` was added to `server.php`, after which the API health endpoint worked.

### Local verification
- On the local PHP server, `GET /api/v1` returned a message confirming that the TutorConnect API was running.
- Swagger UI loaded and displayed the documented API routes.
- `GET /api/v1/books?q=algebra` returned status 200 and eight books; the results also appeared in the Learning books frontend view.
- `GET /api/v1/subjects` returned status 200 and records from the MySQL database.
- Subject test: `POST` returned 201, `PATCH` returned 200, and an invalid name (`A`) returned 400. DELETE was executed twice; the second request returned the expected 404 because the test record had already been deleted.
- GET collection routes for the other entities were checked in Swagger and worked.
- An Open Library outage has not yet been simulated to verify the user-friendly error message and error log.

## Milestone 4

### AI use
- ChatGPT/Codex reviewed the supplied Milestone 3 archive and course materials and added authentication, authorization, request/error logging, connected frontend services and controllers, and API documentation.
- User request: "MOZES LI SVE NADOGRADITI STO SE TRAZI ZA MILESTONE 4 I NARAVNO OSTAVITI I OVU STRUKTURU"
- The implementation uses PHP's built-in HMAC functions for signed JWTs and the existing FlightPHP stack.
- JavaScript syntax was checked with node --check. PHP and MySQL were unavailable in this workspace, so end-to-end verification remains pending.

### Review notes
The supplied example configuration had an empty db_port value. The example was corrected to 3306. Local testing was subsequently performed by the student. See the corrections below.

### Local testing and corrections
1. JWT setup: login returned 500 and error.log pointed to Token.php line 10. The error was consistent with the example secret still being configured. The local configuration needed a private random secret of at least 32 characters. After configuration, the student confirmed registration and login worked.
2. Logout UI: the admin dashboard loaded after login but the navigation still showed login without a logout button. The student identified the missing navigation control, added the authenticated logout button and confirmed it worked.
- Local checks also confirmed 401 without a token, 403 for a student accessing users, successful creation (201), and 400 for invalid input. Request and error log entries were inspected.
