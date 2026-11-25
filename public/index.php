<?php

require_once dirname(__DIR__) . '/app/init.php';

header_remove('X-Powered-By');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; img-src 'self' data:; font-src 'self' https://cdn.jsdelivr.net; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
header('Cross-Origin-Opener-Policy: same-origin');
if (isSecureRequest()) {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

session_name('DTSSESSID');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => APP_COOKIE_PATH,
    'domain' => '',
    'secure' => isSecureRequest(),
    'httponly' => true,
    'samesite' => 'Lax'
]);
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_start();

try {
    $app = new App();
} catch (ValidationException $e) {
    flash('error', $e->getMessage(), 'error');
    redirect('/dashboard', 303);
} catch (AuthorizationException $e) {
    flash('error', 'You are not allowed to perform that action.', 'error');
    redirect(isset($_SESSION['user_id']) ? '/dashboard' : '/auth/login', 303);
} catch (NotFoundException $e) {
    flash('error', 'The requested resource could not be found.', 'error');
    redirect(isset($_SESSION['user_id']) ? '/dashboard' : '/auth/login', 303);
} catch (Throwable $e) {
    reportException($e, [
        'url' => $_GET['url'] ?? '',
        'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
        'user_id' => $_SESSION['user_id'] ?? null
    ]);

    http_response_code(500);
    require APPROOT . '/views/errors/server.php';
}
