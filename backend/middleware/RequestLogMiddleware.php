<?php
class RequestLogMiddleware
{
    private float $started;
    public function before($params) { $this->started = microtime(true); }
    public function after($params)
    {
        $user = Flight::get('user');
        Logger::info('HTTP request', [
            'method' => Flight::request()->method,
            'path' => strtok(Flight::request()->url, '?'),
            'status' => Flight::response()->status(),
            'user_id' => $user['id'] ?? null,
            'role' => $user['role'] ?? null,
            'duration_ms' => round((microtime(true) - $this->started) * 1000, 2),
        ]);
    }
}
