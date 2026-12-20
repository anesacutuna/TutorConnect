<?php
class AuthService
{
    public function login(array $data): array
    {
        Validator::only($data, ['email', 'password']);
        Validator::required($data, ['email', 'password']);
        $email = Validator::email($data['email']);
        $user = (new UserDao())->get_by_email($email);
        if (!$user || !is_string($data['password']) || !password_verify($data['password'], $user['password_hash'])) {
            throw new UnauthorizedException('Invalid email or password.');
        }
        unset($user['password_hash']);
        return ['user' => $user, 'token' => Token::issue($user)];
    }
}
