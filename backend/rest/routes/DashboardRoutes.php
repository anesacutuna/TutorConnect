<?php
Flight::route('GET /api/v1/dashboard', function () {
    Flight::json((new DashboardService())->get(Flight::get('user')));
})->addMiddleware(new AuthMiddleware());
Flight::route('PATCH /api/v1/auth/me', function () {
    $data = Flight::request()->data->getData();
    Validator::only($data, ['full_name', 'email']);
    Flight::json(Flight::user_service()->update($data, (int) Flight::get('user')['id']));
})->addMiddleware(new AuthMiddleware());
