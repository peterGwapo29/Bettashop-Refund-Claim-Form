<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',      // localhost
        'secure'   => false,   // local dev is plain HTTP; set true in production (HTTPS)
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (!isset($_ENV['domain'])) {
    $_ENV['domain'] = 'localhost';
}
