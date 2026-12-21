<?php
// Flight strips the front-controller directory from the request path.
$originalPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
$apiStart = strpos($originalPath, '/api/v1');
if ($apiStart !== false) $_SERVER['SCRIPT_NAME'] = substr($originalPath, 0, $apiStart) . '/index.php';
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/utils/exceptions.php';
require_once __DIR__ . '/utils/Logger.php';

Flight::set('flight.debug', false);
Flight::set('flight.log_errors', false);
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
$apiPosition = strpos($requestPath, '/api/v1');
Flight::set('flight.base_url', $apiPosition === false ? '' : substr($requestPath, 0, $apiPosition));
$config = require __DIR__ . '/config/config.php';

require_once __DIR__ . '/utils/Roles.php';
require_once __DIR__ . '/utils/Token.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';
require_once __DIR__ . '/middleware/RequestLogMiddleware.php';
require_once __DIR__ . '/middleware/ErrorMiddleware.php';
Flight::map('error', [ErrorMiddleware::class, 'handle']);
require_once __DIR__ . '/rest/services/AuthService.php';
require_once __DIR__ . '/rest/services/AccessService.php';
require_once __DIR__ . '/rest/services/DashboardService.php';
$requestLog = new RequestLogMiddleware();
$requestLog->before([]);
register_shutdown_function(function () use ($requestLog) {
    try { $requestLog->after([]); } catch (Throwable) { /* Do not replace the response if logging fails. */ }
});

Flight::map('notFound', function () {
    $method = Flight::request()->method;
    $url = strtok(Flight::request()->url, '?');
    Flight::json(['status' => 404, 'error' => "Endpoint {$method} {$url} does not exist."], 404);
});

Flight::register('user_service', 'UserService');
Flight::register('subject_service', 'SubjectService');
Flight::register('tutor_profile_service', 'TutorProfileService');
Flight::register('booking_service', 'BookingService');
Flight::register('review_service', 'ReviewService');
Flight::register('book_resource_service', 'BookResourceService', [$config]);

Flight::route('GET /api/v1', function () {
    Flight::json(['message' => 'TutorConnect API is running.', 'version' => '1.0']);
});

require __DIR__ . '/rest/routes/AuthRoutes.php';
require __DIR__ . '/rest/routes/DashboardRoutes.php';
foreach (['User', 'Subject', 'TutorProfile', 'Booking', 'Review'] as $entity) {
    require __DIR__ . '/rest/routes/' . $entity . 'Routes.php';
}
require __DIR__ . '/rest/routes/BookResourceRoutes.php';
Flight::start();
