<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

/*
|--------------------------------------------------------------------------
| Authentication Helpers
|--------------------------------------------------------------------------
*/

function currentUserId(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

function currentUserName(): ?string
{
    return $_SESSION['user_name'] ?? null;
}

function currentUserEmail(): ?string
{
    return $_SESSION['user_email'] ?? null;
}

function currentUserRole(): ?string
{
    return $_SESSION['role'] ?? null;
}

function loginUser(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user_id']    = (int)$user['id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['role']       = $user['role'];
}

function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}