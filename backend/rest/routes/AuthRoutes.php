<?php
Flight::route('POST /api/v1/auth/register', function () {
    Flight::json(Flight::user_service()->add(Flight::request()->data->getData()), 201);
});
Flight::route('POST /api/v1/auth/login', function () {
    Flight::json((new AuthService())->login(Flight::request()->data->getData()));
});
Flight::route('GET /api/v1/auth/me', function () {
    Flight::json(Flight::get('user'));
})->addMiddleware(new AuthMiddleware());
