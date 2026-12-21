<?php
// Router for PHP's built-in server. Only frontend assets and public Swagger files are served directly.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$file = realpath(__DIR__ . $path);
$frontend = realpath(__DIR__ . '/frontend');
$docs = realpath(__DIR__ . '/backend/public/v1/docs');
$public = $file && ($file === $frontend || $file === $docs || ($frontend && str_starts_with($file, $frontend . DIRECTORY_SEPARATOR))
    || ($docs && str_starts_with($file, $docs . DIRECTORY_SEPARATOR)));
if ($public && (is_file($file) || (is_dir($file) && (is_file($file . '/index.html') || is_file($file . '/index.php'))))) return false;
if ($path === '/') { header('Location: /frontend/'); exit; }
if (!preg_match('~^/api/v1(?:/|$)~', $path)) { http_response_code(404); exit; }
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/backend/index.php';
