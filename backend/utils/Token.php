<?php
// Signed JWT (HS256). The signature is verified before claims are used.
class Token
{
    private static function secret(): string
    {
        $config = require __DIR__ . '/../config/config.php';
        $secret = $config['jwt_secret'] ?? '';
        if (strlen($secret) < 32 || str_starts_with($secret, 'REPLACE_')) {
            throw new RuntimeException('Configure a private JWT secret of at least 32 characters.');
        }
        return $secret;
    }
    private static function encode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
    private static function decode(string $value): string
    {
        if (!preg_match('/^[A-Za-z0-9_-]+$/D', $value)) throw new UnauthorizedException('Invalid token.');
        $decoded = base64_decode(strtr($value, '-_', '+/'), true);
        if ($decoded === false) throw new UnauthorizedException('Invalid token.');
        return $decoded;
    }
    public static function issue(array $user): string
    {
        $config = require __DIR__ . '/../config/config.php';
        $now = time();
        $header = self::encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256'], JSON_THROW_ON_ERROR));
        $payload = self::encode(json_encode(['iat' => $now, 'exp' => $now + (int) ($config['jwt_expiration'] ?? 86400), 'user' => $user], JSON_THROW_ON_ERROR));
        $message = $header . '.' . $payload;
        return $message . '.' . self::encode(hash_hmac('sha256', $message, self::secret(), true));
    }
    public static function verify(string $token): array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) throw new UnauthorizedException('Invalid token.');
        [$header, $payload, $signature] = $parts;
        $expected = self::encode(hash_hmac('sha256', $header . '.' . $payload, self::secret(), true));
        if (!hash_equals($expected, $signature)) throw new UnauthorizedException('Invalid token.');
        $head = json_decode(self::decode($header), true);
        $claims = json_decode(self::decode($payload), true);
        if (($head['alg'] ?? null) !== 'HS256' || !is_array($claims)
            || !is_int($claims['exp'] ?? null) || $claims['exp'] <= time()
            || !is_int($claims['user']['id'] ?? null) || $claims['user']['id'] < 1) {
            throw new UnauthorizedException('Invalid or expired token.');
        }
        return $claims['user'];
    }
}
