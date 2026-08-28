<?php

declare(strict_types=1);

namespace app\core;


final class Security
{

    private function __construct()
    {
    }

    public static function iniciarSesion(): void
    {

        if (
            session_status() === PHP_SESSION_ACTIVE
        ) {
            return;
        }

        session_set_cookie_params([
            'lifetime' => 0,

            'path' => '/',

            'domain' => '',

            'secure' =>
                !empty($_SERVER['HTTPS'])
                &&
                $_SERVER['HTTPS'] !== 'off',

            'httponly' => true,

            'samesite' => 'Lax',
        ]);

        session_start();
    }

    public static function e(
        ?string $valor
    ): string {

        return htmlspecialchars(
            $valor ?? '',
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }

    public static function csrfToken(): string
    {
        self::iniciarSesion();

        if (
            empty($_SESSION['csrf_token'])
            ||
            !is_string($_SESSION['csrf_token'])
        ) {

            $_SESSION['csrf_token'] =
                bin2hex(
                    random_bytes(32)
                );
        }


        return $_SESSION['csrf_token'];
    }

    public static function csrfField(): string
    {
        return
            '<input
                type="hidden"
                name="csrf_token"
                value="' .
                self::e(
                    self::csrfToken()
                ) .
            '">';
    }

    public static function verifyCsrfToken(
        ?string $token = null
    ): bool {

        self::iniciarSesion();

        if ($token === null) {

            $token =
                $_POST['csrf_token']
                ?? null;
        }

        if (
            empty($_SESSION['csrf_token'])
            ||
            !is_string(
                $_SESSION['csrf_token']
            )
        ) {

            return false;
        }

        if (
            !is_string($token)
            ||
            $token === ''
        ) {

            return false;
        }

        return hash_equals(
            $_SESSION['csrf_token'],
            $token
        );
    }

    public static function requireCsrf(): void
    {
        if (
            !self::verifyCsrfToken()
        ) {

            http_response_code(419);

            exit(
                'Solicitud no válida.'
            );
        }
    }

    public static function regenerateCsrfToken(): void
    {
        self::iniciarSesion();


        $_SESSION['csrf_token'] =
            bin2hex(
                random_bytes(32)
            );
    }

    public static function regenerateSession(): void
    {
        self::iniciarSesion();

        session_regenerate_id(true);
    }

    public static function autenticado(): bool
    {
        self::iniciarSesion();


        return
            !empty(
                $_SESSION['usuario_id']
            );
    }

    public static function usuarioId(): ?int
    {
        self::iniciarSesion();


        if (
            empty(
                $_SESSION['usuario_id']
            )
        ) {

            return null;
        }


        return (int)
            $_SESSION['usuario_id'];
    }

    public static function rol(): ?string
    {
        self::iniciarSesion();


        if (
            empty($_SESSION['rol'])
            ||
            !is_string(
                $_SESSION['rol']
            )
        ) {

            return null;
        }


        return $_SESSION['rol'];
    }

    public static function escuelaId(): ?int
    {
        self::iniciarSesion();


        if (
            empty(
                $_SESSION['escuela_id']
            )
        ) {

            return null;
        }


        return (int)
            $_SESSION['escuela_id'];
    }

    public static function cerrarSesion(): void
    {
        self::iniciarSesion();


        $_SESSION = [];

        if (
            ini_get('session.use_cookies')
        ) {

            $params =
                session_get_cookie_params();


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

    public static function headers(): void
    {

        header(
            'X-Frame-Options: SAMEORIGIN'
        );

        header(
            'X-Content-Type-Options: nosniff'
        );

        header(
            'Referrer-Policy: strict-origin-when-cross-origin'
        );

        header(
            'Permissions-Policy: ' .
            'geolocation=(), ' .
            'microphone=(), ' .
            'camera=()'
        );

        header(
            'X-XSS-Protection: 1; mode=block'
        );

        header(
            'Cache-Control: no-store, no-cache, ' .
            'must-revalidate, max-age=0'
        );

        header(
            'Pragma: no-cache'
        );
    }
}