<?php

declare(strict_types=1);

namespace app\core;

final class Middleware
{

    public static function autenticado(): void
    {

        Security::iniciarSesion();

        if (
            empty(
                $_SESSION['usuario_id']
            )
        ) {

            self::redirect(
                'home'
            );
        }
    }

    public static function escuela(): void
    {

        self::autenticado();

        if (
            ($_SESSION['rol'] ?? '')
            !==
            'ESCUELA'
        ) {

            self::forbidden();
        }

        if (
            empty(
                $_SESSION['escuela_id']
            )
        ) {

            self::forbidden();
        }
    }

    public static function revisor(): void
    {

        self::autenticado();

        if (
            !in_array(
                $_SESSION['rol'] ?? '',
                [
                    'REVISOR',
                    'ADMIN'
                ],
                true
            )
        ) {

            self::forbidden();
        }
    }

    public static function admin(): void
    {

        self::autenticado();

        if (
            ($_SESSION['rol'] ?? '')
            !==
            'ADMIN'
        ) {

            self::forbidden();
        }
    }

    private static function redirect(
        string $url
    ): never {

        header(
            'Location: ?url=' .
            urlencode($url)
        );

        exit;
    }

    private static function forbidden(): never
    {
        http_response_code(403);


        exit(
            'Acceso no autorizado.'
        );
    }
}