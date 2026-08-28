<?php

declare(strict_types=1);

namespace app\controllers;

use app\core\Controller;
use app\core\Middleware;
use app\core\Security;
use app\models\Escuela;
use app\models\PlanMejora;
use app\models\Informe;

class EscuelaController extends Controller
{
    private Escuela $escuela;

    private PlanMejora $plan;

    private Informe $informe;

    public function __construct()
    {
        Middleware::escuela();

        $this->escuela = new Escuela();

        $this->plan = new PlanMejora();

        $this->informe = new Informe();
    }

    public function dashboard(): void
    {
 
        $escuelaId = (int) (
            $_SESSION['escuela_id'] ?? 0
        );


        if ($escuelaId <= 0) {

            $this->redirect('home');

            return;
        }

        $escuela = $this->escuela->buscarPorId(
            $escuelaId
        );


        if (!$escuela) {

            $this->cerrarSesion();

            return;
        }

        $informes = $this->plan->obtenerPorEscuela(
            $escuelaId
        );

        $etapas = $this->plan->etapasDisponibles(
            $escuelaId
        );

        $directivos = $this->escuela->obtenerDirectivos(
            $escuelaId
        );

        $diagnostico = $this->informe->obtenerDiagnostico(
            $escuelaId
        );


        $diagnosticoCompletado = false;

        $estadoDiagnostico = 'NO_INICIADO';


        if ($diagnostico) {

            $estadoDiagnostico = strtoupper(
                trim(
                    (string) (
                        $diagnostico['estado']
                        ?? 'NO_INICIADO'
                    )
                )
            );


            if (
                in_array(
                    $estadoDiagnostico,
                    [
                        'ENVIADO',
                        'OBSERVADO'
                    ],
                    true
                )
            ) {

                $diagnosticoCompletado = true;
            }
        }

        $escuela['diagnostico_completado'] =
            $diagnosticoCompletado ? 1 : 0;

        $escuela['diagnostico_estado'] =
            $estadoDiagnostico;

        $_SESSION['diagnostico_completado'] =
            $diagnosticoCompletado ? 1 : 0;

        $_SESSION['diagnostico_estado'] =
            $estadoDiagnostico;

        $this->view(
            'escuela/dashboard',
            [
                'escuela' =>
                    $escuela,

                'informes' =>
                    $informes,

                'etapas' =>
                    $etapas,

                'directivos' =>
                    $directivos,

                'diagnostico' =>
                    $diagnostico,

                'diagnosticoCompletado' =>
                    $diagnosticoCompletado,

                'estadoDiagnostico' =>
                    $estadoDiagnostico
            ]
        );
    }

public function historial(): void
{
    $escuelaId = (int) (
        $_SESSION['escuela_id'] ?? 0
    );

    if ($escuelaId <= 0) {

        $this->redirect('home');

        return;
    }

    $escuela = $this->escuela->buscarPorId(
        $escuelaId
    );

    if (!$escuela) {

        $this->cerrarSesion();

        return;
    }

    $tipo = strtoupper(
        trim(
            (string) (
                $_GET['tipo'] ?? ''
            )
        )
    );

    $estado = strtoupper(
        trim(
            (string) (
                $_GET['estado'] ?? ''
            )
        )
    );

    $anioTexto = trim(
        (string) (
            $_GET['anio'] ?? ''
        )
    );

    $anio = null;

    if (
        $anioTexto !== ''
        &&
        ctype_digit($anioTexto)
    ) {

        $anio = (int) $anioTexto;
    }

    $tiposPermitidos = [
        '',
        'DIAGNOSTICO',
        'ELABORACION',
        'PARCIAL',
        'FINAL'
    ];

    if (
        !in_array(
            $tipo,
            $tiposPermitidos,
            true
        )
    ) {

        $tipo = '';
    }

    $estadosPermitidos = [
        '',
        'NO_INICIADO',
        'BORRADOR',
        'ENVIADO',
        'OBSERVADO'
    ];

    if (
        !in_array(
            $estado,
            $estadosPermitidos,
            true
        )
    ) {

        $estado = '';
    }

    $informes =
        $this->informe->historialEscuela(
            $escuelaId,
            $tipo !== '' ? $tipo : null,
            $estado !== '' ? $estado : null,
            $anio
        );

    $anios =
        $this->informe->aniosHistorialEscuela(
            $escuelaId
        );

    $this->view(
        'escuela/historial',
        [
            'escuela' =>
                $escuela,

            'informes' =>
                $informes,

            'anios' =>
                $anios,

            'filtroTipo' =>
                $tipo,

            'filtroEstado' =>
                $estado,

            'filtroAnio' =>
                $anio
        ]
    );
}    
    
    public function verificar(): void
    {
        $escuelaId = (int) (
            $_SESSION['escuela_id'] ?? 0
        );


        if ($escuelaId <= 0) {

            $this->redirect('home');

            return;
        }


        $escuela = $this->escuela->buscarPorId(
            $escuelaId
        );


        if (!$escuela) {

            $this->cerrarSesion();

            return;
        }


        $directivos = $this->escuela->obtenerDirectivos(
            $escuelaId
        );


        $this->view(
            'escuela/verificar',
            [
                'escuela' =>
                    $escuela,

                'directivos' =>
                    $directivos
            ]
        );
    }

    public function actualizar(): void
    {
        $escuelaId = (int) (
            $_SESSION['escuela_id'] ?? 0
        );


        if ($escuelaId <= 0) {

            $this->redirect('home');

            return;
        }


        $escuela = $this->escuela->buscarPorId(
            $escuelaId
        );


        if (!$escuela) {

            $_SESSION['error'] =
                'No se encontró la información de la escuela.';

            $this->redirect(
                'escuela/dashboard'
            );

            return;
        }


        $directivos = $this->escuela->obtenerDirectivos(
            $escuelaId
        );


        if (!$directivos) {

            $directivos = [
                'director' =>
                    '',

                'subdirector' =>
                    ''
            ];
        }


        $this->view(
            'escuela/actualizar',
            [
                'escuela' =>
                    $escuela,

                'directivos' =>
                    $directivos
            ]
        );
    }

    public function guardarActualizacion(): void
    {
        if (
            $_SERVER['REQUEST_METHOD']
            !== 'POST'
        ) {

            $this->redirect(
                'escuela/actualizar'
            );

            return;
        }

        $token = (string) (
            $_POST['csrf_token'] ?? ''
        );


        Security::verifyCsrfToken(
            $token
        );


        $escuelaId = (int) (
            $_SESSION['escuela_id'] ?? 0
        );


        if ($escuelaId <= 0) {

            $this->redirect('home');

            return;
        }

        $nombre = trim(
            (string) (
                $_POST['nombre'] ?? ''
            )
        );

        $entidad = trim(
            (string) (
                $_POST['entidad'] ?? ''
            )
        );

        $municipio = trim(
            (string) (
                $_POST['municipio'] ?? ''
            )
        );

        $telefono = trim(
            (string) (
                $_POST['telefono'] ?? ''
            )
        );

        $correo = trim(
            (string) (
                $_POST['correo'] ?? ''
            )
        );

        $direccion = trim(
            (string) (
                $_POST['direccion'] ?? ''
            )
        );

        $director = trim(
            (string) (
                $_POST['director'] ?? ''
            )
        );

        $subdirector = trim(
            (string) (
                $_POST['subdirector'] ?? ''
            )
        );

        if ($nombre === '') {

            $_SESSION['error'] =
                'El nombre de la escuela es obligatorio.';

            $this->redirect(
                'escuela/actualizar'
            );

            return;
        }

        if (
            $correo !== ''
            &&
            !filter_var(
                $correo,
                FILTER_VALIDATE_EMAIL
            )
        ) {

            $_SESSION['error'] =
                'El correo electrónico no es válido.';

            $this->redirect(
                'escuela/actualizar'
            );

            return;
        }


        $actualizado =
            $this->escuela->actualizar(
                $escuelaId,
                $nombre,
                $entidad,
                $municipio,
                $telefono,
                $correo,
                $direccion
            );


        if (!$actualizado) {

            $_SESSION['error'] =
                'No fue posible actualizar los datos de la escuela.';

            $this->redirect(
                'escuela/actualizar'
            );

            return;
        }

        $directivosActualizados =
            $this->escuela->actualizarDirectivos(
                $escuelaId,
                $director,
                $subdirector
            );


        if (!$directivosActualizados) {

            $_SESSION['error'] =
                'Los datos de la escuela se actualizaron, pero hubo un problema al guardar los directivos.';

            $this->redirect(
                'escuela/actualizar'
            );

            return;
        }

        $_SESSION['success'] =
            'Los cambios se guardaron correctamente.';


        $this->redirect(
            'escuela/dashboard'
        );
    }

    private function cerrarSesion(): never
    {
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


        header(
            'Location: /?url=home',
            true,
            302
        );


        exit;
    }
}