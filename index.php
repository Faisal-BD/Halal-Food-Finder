<?php
/**
 * Front controller — every request is routed through here.
 * URL shape:  /controller/method/param   (rewritten to ?url=... by .htaccess)
 */

/* ------------------------------------------------------------------ *
 * Secure session cookie (HttpOnly + SameSite + Secure over HTTPS)
 * ------------------------------------------------------------------ */
$https = (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off')
      || (($_SERVER['SERVER_PORT'] ?? null) == 443)
      || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'secure'   => $https,
    'samesite' => 'Strict',
]);
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/core/helpers.php';

/* ------------------------------------------------------------------ *
 * Autoloader for controllers + models
 * ------------------------------------------------------------------ */
spl_autoload_register(function (string $class): void {
    foreach (['app/controllers/', 'app/models/'] as $path) {
        $file = __DIR__ . '/' . $path . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

/* ------------------------------------------------------------------ *
 * Parse the URL
 * ------------------------------------------------------------------ */
$url   = isset($_GET['url']) ? trim((string) $_GET['url'], '/') : 'home';
$url   = filter_var($url, FILTER_SANITIZE_URL);
$parts = $url === '' ? [] : explode('/', $url);

$controllerName = ucfirst(strtolower($parts[0] ?? 'home')) . 'Controller';
$method         = preg_replace('/[^a-zA-Z0-9_]/', '', $parts[1] ?? 'index');
$param          = $parts[2] ?? null;

$controllerFile = __DIR__ . '/app/controllers/' . $controllerName . '.php';

// Never allow magic / internal methods (those starting with "_") to be routed.
$methodIsPublicRoute = $method !== '' && $method[0] !== '_';

/* ------------------------------------------------------------------ *
 * Dispatch
 * ------------------------------------------------------------------ */
if (is_file($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    if ($methodIsPublicRoute && method_exists($controller, $method)) {
        $controller->$method($param);
    } else {
        $controller->index();
    }
} else {
    http_response_code(404);
    require_once __DIR__ . '/app/controllers/HomeController.php';
    (new HomeController())->index();
}
