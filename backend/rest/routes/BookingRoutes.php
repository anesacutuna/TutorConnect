<?php
Flight::route('GET /api/v1/bookings', function () {
    Flight::json((new AccessService(Flight::get('user')))->all('bookings'));
})->addMiddleware(new AuthMiddleware());
Flight::route('GET /api/v1/bookings/@id:[0-9]+', function ($id) {
    Flight::json((new AccessService(Flight::get('user')))->get('bookings', (int) $id));
})->addMiddleware(new AuthMiddleware());
Flight::route('POST /api/v1/bookings', function () {
    $data = Flight::request()->data->getData();
    Flight::json((new AccessService(Flight::get('user')))->create('bookings', $data), 201);
})->addMiddleware(new AuthMiddleware());
Flight::route('PUT /api/v1/bookings/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    Flight::json((new AccessService(Flight::get('user')))->update('bookings', (int) $id, $data, true));
})->addMiddleware(new AuthMiddleware());
Flight::route('PATCH /api/v1/bookings/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    Flight::json((new AccessService(Flight::get('user')))->update('bookings', (int) $id, $data, false));
})->addMiddleware(new AuthMiddleware());
Flight::route('DELETE /api/v1/bookings/@id:[0-9]+', function ($id) {
    Flight::json((new AccessService(Flight::get('user')))->remove('bookings', (int) $id));
})->addMiddleware(new AuthMiddleware());
