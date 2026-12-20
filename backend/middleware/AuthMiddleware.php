<?php
class AuthMiddleware
{
    public function before($params)
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        if (!$header && function_exists('getallheaders')) {
            foreach (getallheaders() as $key => $value) {
                if (strtolower($key) === 'authorization') $header = $value;
            }
        }
        if (!preg_match('/^Bearer\s+(\S+)$/i', $header, $matches)) {
            throw new UnauthorizedException('Missing authentication token.');
        }
        $claims = Token::verify($matches[1]);
        // Reload the account so deleted users and changed roles take effect immediately.
        try {
            $user = Flight::user_service()->get_by_id($claims['id']);
        } catch (NotFoundException) {
            throw new UnauthorizedException('Account no longer exists.');
        }
        Flight::set('user', $user);
    }
}
