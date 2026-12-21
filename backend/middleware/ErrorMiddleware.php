<?php
class ErrorMiddleware
{
    public static function handle(Throwable $error): void
    {
        $status = $error instanceof HttpException ? $error->get_status() : 500;
        $message = $status < 500 || $status === 503 ? $error->getMessage() : 'Something went wrong on the server. Please try again later.';
        Logger::error('API request failed', [
            'method' => Flight::request()->method,
            'path' => strtok(Flight::request()->url, '?'),
            'status' => $status,
            'user_id' => Flight::get('user')['id'] ?? null,
            'type' => get_class($error),
            'source' => basename($error->getFile()),
            'line' => $error->getLine(),
        ]);
        Flight::response()->clearBody()->status($status)->header('Content-Type', 'application/json')
            ->write(json_encode(['status' => $status, 'error' => $message], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE))
            ->send();
    }
}
