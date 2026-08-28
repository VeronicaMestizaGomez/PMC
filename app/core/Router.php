<?php

declare(strict_types=1);

namespace app\core;

use app\controllers\AdminController;
use app\controllers\AdminEscuelaController;
use app\controllers\AdminRevisorController;
use app\controllers\EscuelaController;
use app\controllers\HomeController;
use app\controllers\InformeController;
use app\controllers\LoginController;
use app\controllers\MaterialController;
use app\controllers\MaterialPublicController;
use app\controllers\PerfilController;
use app\controllers\PlanController;
use app\controllers\PreguntaController;
use app\controllers\RevisorController;

final class Router
{
    private function __construct()
    {
    }


    public static function dispatch(): void
    {
        $url = $_GET['url'] ?? 'home';


        if (!is_string($url)) {
            self::notFound();
        }


        $url = trim(
            $url,
            '/'
        );


        $url = rawurldecode(
            $url
        );

        $routes = [

            'home' => [
                HomeController::class,
                'index',
            ],

            'login' => [
                LoginController::class,
                'index',
            ],

            'login/escuela' => [
                LoginController::class,
                'escuela',
            ],

            'login/revisor' => [
                LoginController::class,
                'revisor',
            ],

            'login/ingresarEscuela' => [
                LoginController::class,
                'ingresarEscuela',
            ],

            'login/ingresarRevisor' => [
                LoginController::class,
                'ingresarRevisor',
            ],

            'login/logout' => [
                LoginController::class,
                'logout',
            ],

            'material/ver' => [
                MaterialPublicController::class,
                'ver',
            ],

            'admin/dashboard' => [
                AdminController::class,
                'dashboard',
            ],

            'admin/periodos' => [
                AdminController::class,
                'periodos',
            ],

            'admin/periodos/guardar' => [
                AdminController::class,
                'guardarPeriodo',
            ],

            'admin/guardarPeriodo' => [
                AdminController::class,
                'guardarPeriodo',
            ],

            'admin/periodos/cambiarEstado' => [
                AdminController::class,
                'cambiarEstadoPeriodo',
            ],

            'admin/cambiarEstadoPeriodo' => [
                AdminController::class,
                'cambiarEstadoPeriodo',
            ],

            'admin/informes' => [
                AdminController::class,
                'informes',
            ],


            'admin/escuela' => [
                AdminEscuelaController::class,
                'index',
            ],

            'admin/escuela/editar' => [
                AdminEscuelaController::class,
                'editar',
            ],

            'admin/escuela/actualizar' => [
                AdminEscuelaController::class,
                'actualizar',
            ],
            'admin/escuela/guardar' => [
    AdminEscuelaController::class,
    'guardar',
],

            'admin/escuela/cambiarEstado' => [
                AdminEscuelaController::class,
                'cambiarEstado',
            ],

            'usuario' => [
                AdminRevisorController::class,
                'index',
            ],

            'admin/revisores' => [
                AdminRevisorController::class,
                'index',
            ],

            'admin/revisores/guardar' => [
                AdminRevisorController::class,
                'guardar',
            ],

            'admin/revisores/cambiarEstado' => [
                AdminRevisorController::class,
                'cambiarEstado',
            ],

            'admin/revisores/cambiarPassword' => [
                AdminRevisorController::class,
                'cambiarPassword',
            ],

            'admin/materiales' => [
                MaterialController::class,
                'index',
            ],

            'admin/materiales/guardar' => [
                MaterialController::class,
                'guardar',
            ],

            'admin/materiales/cambiarEstado' => [
                MaterialController::class,
                'cambiarEstado',
            ],

            'admin/materiales/descargar' => [
                MaterialController::class,
                'descargar',
            ],

            'escuela/dashboard' => [
                EscuelaController::class,
                'dashboard',
            ],

            'escuela/verificar' => [
                EscuelaController::class,
                'verificar',
            ],

            'escuela/actualizar' => [
                EscuelaController::class,
                'actualizar',
            ],

            'escuela/guardarActualizacion' => [
                EscuelaController::class,
                'guardarActualizacion',
            ],
            'escuela/historial' => [
    EscuelaController::class,
    'historial',
],

            'informe/captura' => [
                InformeController::class,
                'captura',
            ],

            'informe/guardar' => [
                InformeController::class,
                'guardar',
            ],

            'informe/historial' => [
                InformeController::class,
                'historial',
            ],

            'informe/ver' => [
                InformeController::class,
                'ver',
            ],

            'informe/imprimir' => [
                InformeController::class,
                'imprimir',
            ],

            'perfil/editar' => [
                PerfilController::class,
                'editar',
            ],

            'perfil/guardar' => [
                PerfilController::class,
                'guardar',
            ],

            'plan' => [
                PlanController::class,
                'index',
            ],

            'plan/entrar' => [
                PlanController::class,
                'entrar',
            ],

            'pregunta' => [
                PreguntaController::class,
                'index',
            ],

            'pregunta/crear' => [
                PreguntaController::class,
                'crear',
            ],

            'pregunta/guardar' => [
                PreguntaController::class,
                'guardar',
            ],

            'pregunta/editar' => [
                PreguntaController::class,
                'editar',
            ],

            'pregunta/actualizar' => [
                PreguntaController::class,
                'actualizar',
            ],

            'pregunta/cambiarEstado' => [
                PreguntaController::class,
                'cambiarEstado',
            ],

            'pregunta/agregarOpcion' => [
                PreguntaController::class,
                'agregarOpcion',
            ],

            'pregunta/eliminarOpcion' => [
                PreguntaController::class,
                'eliminarOpcion',
            ],

            'revisor/dashboard' => [
                RevisorController::class,
                'dashboard',
            ],

            'revisor/revisar' => [
                RevisorController::class,
                'revisar',
            ],

            'revisor/observar' => [
                RevisorController::class,
                'observar',
            ],

            'revisor/historial' => [
                RevisorController::class,
                'historial',
            ],

            'revisor/informe/ver' => [
                RevisorController::class,
                'verInforme',
            ],

            'revisor/informe/imprimir' => [
                RevisorController::class,
                'imprimirInforme',
            ],
        ];

        if (!isset($routes[$url])) {
            self::notFound();
        }


        [
            $controller,
            $method
        ] = $routes[$url];

        $instance = new $controller();

        if (!method_exists(
            $instance,
            $method
        )) {
            self::notFound();
        }

        $instance->$method();
    }

    private static function notFound(): never
    {
        http_response_code(404);

        exit(
            'Página no encontrada.'
        );
    }
}