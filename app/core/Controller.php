<?php

declare(strict_types=1);

namespace app\core;

abstract class Controller
{
    protected function view(
        string $view,
        array $data = []
    ): void {

        extract($data, EXTR_SKIP);

        $viewPath =
            dirname(__DIR__)
            . '/views/'
            . $view
            . '.php';


        if (!is_file($viewPath)) {

            http_response_code(500);

            exit(
                'Vista no encontrada: '
                . htmlspecialchars($view)
            );
        }

        $headerPath =
            dirname(__DIR__)
            . '/views/layouts/header.php';


        if (is_file($headerPath)) {

            require $headerPath;

        }

        require $viewPath;

        $footerPath =
            dirname(__DIR__)
            . '/views/layouts/footer.php';


        if (is_file($footerPath)) {

            require $footerPath;

        }
    }


    protected function redirect(
        string $url
    ): never {

        if (
            str_starts_with($url, 'http://')
            ||
            str_starts_with($url, 'https://')
            ||
            str_starts_with($url, '/')
        ) {

            header(
                'Location: ' . $url
            );

            exit;
        }

        header(
            'Location: /?url='
            . urlencode($url)
        );

        exit;
    }
}