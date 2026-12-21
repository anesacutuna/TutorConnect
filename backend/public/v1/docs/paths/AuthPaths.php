<?php
use OpenApi\Attributes as OA;
class AuthPaths
{
    #[OA\Post(path: '/api/v1/auth/register', tags: ['Authentication'], summary: 'Register a student',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UserInput')),
        responses: [
            new OA\Response(response: 201, description: 'Student created', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 400, description: 'Invalid input', content: new OA\JsonContent(ref: '#/components/schemas/ApiError'))
        ])]
    public function register(): void {}
    #[OA\Post(path: '/api/v1/auth/login', tags: ['Authentication'], summary: 'Issue a JWT',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', required: ['email','password'], properties: [
            new OA\Property(property: 'email', type: 'string', format: 'email'),
            new OA\Property(property: 'password', type: 'string', format: 'password')
        ])),
        responses: [
            new OA\Response(response: 200, description: 'User and token', content: new OA\JsonContent(type: 'object', properties: [
                new OA\Property(property: 'user', ref: '#/components/schemas/User'),
                new OA\Property(property: 'token', type: 'string')
            ])),
            new OA\Response(response: 401, description: 'Invalid credentials', content: new OA\JsonContent(ref: '#/components/schemas/ApiError'))
        ])]
    public function login(): void {}
    #[OA\Get(path: '/api/v1/auth/me', tags: ['Authentication'], summary: 'Current user',
        security: [['bearerAuth' => []]], responses: [
            new OA\Response(response: 200, description: 'Current user', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 401, description: 'Invalid or missing token', content: new OA\JsonContent(ref: '#/components/schemas/ApiError'))
        ])]
    public function me(): void {}
    #[OA\Patch(path: '/api/v1/auth/me', tags: ['Authentication'], summary: 'Update name and email',
        security: [['bearerAuth' => []]], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(type: 'object', properties: [
            new OA\Property(property: 'full_name', type: 'string'), new OA\Property(property: 'email', type: 'string', format: 'email')
        ])), responses: [
            new OA\Response(response: 200, description: 'Updated user', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 400, description: 'Invalid input', content: new OA\JsonContent(ref: '#/components/schemas/ApiError')),
            new OA\Response(response: 401, description: 'Invalid token', content: new OA\JsonContent(ref: '#/components/schemas/ApiError'))
        ])]
    public function update(): void {}
    #[OA\Get(path: '/api/v1/dashboard', tags: ['API'], summary: 'Role-specific dashboard counts',
        security: [['bearerAuth' => []]], responses: [
            new OA\Response(response: 200, description: 'Dashboard counts', content: new OA\JsonContent(type: 'object')),
            new OA\Response(response: 401, description: 'Invalid token', content: new OA\JsonContent(ref: '#/components/schemas/ApiError'))
        ])]
    public function dashboard(): void {}
}
