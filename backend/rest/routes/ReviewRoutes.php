<?php
Flight::route('GET /api/v1/reviews', function () {
    Flight::json((new AccessService(Flight::get('user')))->all('reviews'));
})->addMiddleware(new AuthMiddleware());
Flight::route('GET /api/v1/reviews/@id:[0-9]+', function ($id) {
    Flight::json((new AccessService(Flight::get('user')))->get('reviews', (int) $id));
})->addMiddleware(new AuthMiddleware());
Flight::route('POST /api/v1/reviews', function () {
    $data = Flight::request()->data->getData();
    Flight::json((new AccessService(Flight::get('user')))->create('reviews', $data), 201);
})->addMiddleware(new AuthMiddleware());
Flight::route('PUT /api/v1/reviews/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    Flight::json((new AccessService(Flight::get('user')))->update('reviews', (int) $id, $data, true));
})->addMiddleware(new AuthMiddleware());
Flight::route('PATCH /api/v1/reviews/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    Flight::json((new AccessService(Flight::get('user')))->update('reviews', (int) $id, $data, false));
})->addMiddleware(new AuthMiddleware());
Flight::route('DELETE /api/v1/reviews/@id:[0-9]+', function ($id) {
    Flight::json((new AccessService(Flight::get('user')))->remove('reviews', (int) $id));
})->addMiddleware(new AuthMiddleware());
