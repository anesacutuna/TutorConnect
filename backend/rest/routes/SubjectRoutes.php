<?php
// Lab 05 pattern: routes only read the request, call a service, and return JSON.
Flight::route('GET /api/v1/subjects', function () {
    Flight::json(Flight::subject_service()->get_all());
});
Flight::route('GET /api/v1/subjects/@id:[0-9]+', function ($id) {
    Flight::json(Flight::subject_service()->get_by_id((int) $id));
});
Flight::route('POST /api/v1/subjects', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::subject_service()->add($data), 201);
})->addMiddleware(new AuthMiddleware())->addMiddleware(new RoleMiddleware([Roles::ADMIN]));
Flight::route('PUT /api/v1/subjects/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::subject_service()->update($data, (int) $id, true));
})->addMiddleware(new AuthMiddleware())->addMiddleware(new RoleMiddleware([Roles::ADMIN]));
Flight::route('PATCH /api/v1/subjects/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::subject_service()->update($data, (int) $id));
})->addMiddleware(new AuthMiddleware())->addMiddleware(new RoleMiddleware([Roles::ADMIN]));
Flight::route('DELETE /api/v1/subjects/@id:[0-9]+', function ($id) {
    Flight::json(Flight::subject_service()->delete((int) $id));
})->addMiddleware(new AuthMiddleware())->addMiddleware(new RoleMiddleware([Roles::ADMIN]));
