<?php
class RoleMiddleware
{
    public function __construct(private array $allowed_roles) {}
    public function before($params)
    {
        $user = Flight::get('user');
        if (!in_array($user['role'] ?? null, $this->allowed_roles, true)) {
            throw new ForbiddenException();
        }
    }
}
