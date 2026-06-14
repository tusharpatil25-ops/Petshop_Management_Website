<?php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Redirect to login if user is not authenticated.
 */
function requireLogin(): void
{
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Escape output for HTML display (XSS prevention).
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize input string.
 */
function sanitizeInput(?string $value): string
{
    return trim($value ?? '');
}

/**
 * Validate login credentials.
 */
function validateLogin(string $username, string $password): bool
{
    $users = json_decode(VALID_USERS, true);

    if (!is_array($users)) {
        return false;
    }

    return isset($users[$username]) && $users[$username] === $password;
}

/**
 * Validate password strength (min 3 chars for legacy compatibility).
 */
function validatePassword(string $password): bool
{
    return strlen($password) >= 3;
}

/**
 * Set a flash notification message.
 */
function setFlash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

/**
 * Get and clear flash notification.
 */
function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}
