<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db_connect.php';

function isLoggedIn()
{
    return !empty($_SESSION['user']);
}

function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function loginUser($username, $password)
{
    $db = getDb();
    $stmt = $db->prepare('SELECT id, username, password, full_name, role FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && $password === $user['password']) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'full_name' => $user['full_name'],
            'role' => $user['role'],
        ];
        return true;
    }

    return false;
}

function logoutUser()
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function currentUser()
{
    return $_SESSION['user'] ?? null;
}
