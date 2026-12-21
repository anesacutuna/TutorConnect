<?php
// Lab 05 pattern: routes only read the request, call a service, and return JSON.
Flight::route('GET /api/v1/users', function () {
    Flight::json(Flight::user_service()->get_all());
})->addMiddleware(new AuthMiddleware())->addMiddleware(new RoleMiddleware([Roles::ADMIN]));
Flight::route('GET /api/v1/users/@id:[0-9]+', function ($id) {
    Flight::json(Flight::user_service()->get_by_id((int) $id));
})->addMiddleware(new AuthMiddleware())->addMiddleware(new RoleMiddleware([Roles::ADMIN]));
Flight::route('POST /api/v1/users', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::user_service()->admin_save($data, null, (int) Flight::get('user')['id']), 201);
})->addMiddleware(new AuthMiddleware())->addMiddleware(new RoleMiddleware([Roles::ADMIN]));
Flight::route('PUT /api/v1/users/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::user_service()->admin_save($data, (int) $id, (int) Flight::get('user')['id'], true));
})->addMiddleware(new AuthMiddleware())->addMiddleware(new RoleMiddleware([Roles::ADMIN]));
Flight::route('PATCH /api/v1/users/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::user_service()->admin_save($data, (int) $id, (int) Flight::get('user')['id']));
})->addMiddleware(new AuthMiddleware())->addMiddleware(new RoleMiddleware([Roles::ADMIN]));
Flight::route('DELETE /api/v1/users/@id:[0-9]+', function ($id) {
    if ((int) $id === (int) Flight::get('user')['id']) throw new ValidationException('You cannot delete your own account.');
    Flight::json(Flight::user_service()->delete((int) $id));
})->addMiddleware(new AuthMiddleware())->addMiddleware(new RoleMiddleware([Roles::ADMIN]));
