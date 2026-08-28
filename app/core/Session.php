<?php

declare(strict_types=1);

namespace app\core;

final class Session
{
    private function __construct()
    {
    }
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $sessionTime = (int) ($_ENV['SESSION_TIME'] ?? 60);

        if ($sessionTime <= 0) {
            $sessionTime = 60;
        }

        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_strict_mode', '1');
        ini_set('session.cookie_httponly', '1');

        $secure = false;

        session_set_cookie_params([
            'lifetime' => $sessionTime * 60,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();

        self::checkTimeout();
    }

    public static function regenerate(): void
    {
        self::start();

        session_regenerate_id(true);

        $_SESSION['_last_activity'] = time();
    }

    public static function set(
        string $key,
        mixed $value
    ): void {
        self::start();

        $_SESSION[$key] = $value;
    }

    public static function get(
        string $key,
        mixed $default = null
    ): mixed {
        self::start();

        return $_SESSION[$key] ?? $default;
    }

    public static function has(string $key): bool
    {
        self::start();

        return isset($_SESSION[$key]);
    }

    public static function remove(string $key): void
    {
        self::start();

        unset($_SESSION[$key]);
    }

    public static function destroy(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'] ?? '',
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();
    }

    private static function checkTimeout(): void
    {
        $sessionTime = (int) ($_ENV['SESSION_TIME'] ?? 60);

        $lastActivity = $_SESSION['_last_activity'] ?? null;

        if (
            $lastActivity !== null &&
            time() - (int) $lastActivity > ($sessionTime * 60)
        ) {
            self::destroy();

            session_start();
        }

        $_SESSION['_last_activity'] = time();
    }
}