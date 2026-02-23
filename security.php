<?php

declare(strict_types=1);

function secure_session_start(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $isSecure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();

        if (empty($_SESSION['initiated'])) {
            session_regenerate_id(true);
            $_SESSION['initiated'] = true;
        }

        $ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
        if (empty($_SESSION['ua'])) {
            $_SESSION['ua'] = hash('sha256', $ua);
        } elseif (!hash_equals((string)$_SESSION['ua'], hash('sha256', $ua))) {
            $_SESSION = [];
            session_destroy();
            header('Location: login.php');
            exit();
        }

        $now = time();
        $timeoutSeconds = 20 * 60;
        $last = (int)($_SESSION['last_activity'] ?? 0);
        if ($last > 0 && ($now - $last) > $timeoutSeconds) {
            $_SESSION = [];
            session_destroy();
            header('Location: login.php');
            exit();
        }
        $_SESSION['last_activity'] = $now;
    }
}

function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}

function flash_set(string $key, string $message): void
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        $_SESSION['flash'] = [];
    }
    $_SESSION['flash'][$key] = $message;
}

function flash_get(string $key): string
{
    $msg = '';
    if (isset($_SESSION['flash']) && is_array($_SESSION['flash']) && isset($_SESSION['flash'][$key]) && is_string($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
    }
    return $msg;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function get_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function require_valid_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(400);
        echo 'Invalid request';
        exit();
    }
}

function post_string(string $key, int $maxLen = 255): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    $value = trim($value);
    if (strlen($value) > $maxLen) {
        $value = substr($value, 0, $maxLen);
    }
    return $value;
}

function post_int(string $key): ?int
{
    $value = $_POST[$key] ?? null;
    if ($value === null) {
        return null;
    }
    $intVal = filter_var($value, FILTER_VALIDATE_INT);
    return ($intVal === false) ? null : (int)$intVal;
}
