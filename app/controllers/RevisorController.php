<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Informe;
use app\models\Observacion;

class RevisorController
{
    private Informe $informe;

    private Observacion $observacion;


    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->informe = new Informe();

        $this->observacion = new Observacion();
    }

    private function usuarioSesion(): ?array
    {
        $usuario = $_SESSION['usuario'] ?? null;

        if (
            is_array($usuario)
            &&
            !empty($usuario)
        ) {
            return $usuario;
        }

        $usuarioId = (int) (
            $_SESSION['usuario_id'] ?? 0
        );

        if ($usuarioId > 0) {

            return [
                'id' =>
                    $usuarioId,

                'usuario' =>
                    $_SESSION['usuario_nombre']
                    ?? 'Revisor',

                'rol' =>
                    $_SESSION['rol']
                    ?? 'REVISOR'
            ];
        }

        return null;
    }

    private function revisorId(): int
    {
        $usuario = $this->usuarioSesion();

        if (!$usuario) {
            return 0;
        }

        return (int) (
            $usuario['id']
            ??
            $usuario['usuario_id']
            ??
            0
        );
    }

    private function verificarRevisor(): array
    {
        $usuario = $this->usuarioSesion();

        if (!$usuario) {

            $_SESSION['error'] =
                'Debes iniciar sesión.';

            $this->redireccionar('login');
        }

        $rol = strtoupper(
            trim(
                (string) (
                    $usuario['rol']
                    ?? ''
                )
            )
        );

        if ($rol !== 'REVISOR') {

            $_SESSION['error'] =
                'No tienes permisos para acceder al panel de revisor.';

            $this->redireccionar('login');
        }

        if ($this->revisorId() <= 0) {

            $_SESSION['error'] =
                'No se pudo identificar al revisor.';

            $this->redireccionar('login');
        }

        return $usuario;
    }

    private function redireccionar(
        string $url
    ): never {

        header(
            'Location: /?url=' . $url
        );

        exit;
    }

    private function vista(
        string $vista,
        array $datos = []
    ): void {

        extract(
            $datos,
            EXTR_SKIP
        );

        $archivo =
            __DIR__
            . '/../views/'
            . $vista
            . '.php';

        if (!is_file($archivo)) {

            http_response_code(500);

            echo '
                <div style="
                    font-family: Arial;
                    padding: 30px;
                    color: #8b1e3f;
                ">

                    <h2>
                        Error de vista
                    </h2>

                    <p>
                        No se encontró la vista:
                        <strong>'
                        . htmlspecialchars(
                            $vista . '.php',
                            ENT_QUOTES,
                            'UTF-8'
                        )
                        . '</strong>
                    </p>

                </div>
            ';

            exit;
        }

        require $archivo;
    }

    public function dashboard(): void
    {
        $usuario =
            $this->verificarRevisor();

        $resultados =
            $this->informe
                ->informesParaRevision();

        $informesPendientes = [];

        $historial = [];


        foreach (
            $resultados as $informe
        ) {

            $estado =
                strtoupper(
                    trim(
                        (string) (
                            $informe['estado']
                            ?? ''
                        )
                    )
                );

            if ($estado === 'ENVIADO') {

                $informesPendientes[] =
                    $informe;
            }

            if ($estado === 'OBSERVADO') {

                $historial[] =
                    $informe;
            }
        }


        $pendientes =
            count(
                $informesPendientes
            );

        $revisados =
            count(
                $historial
            );


        $totalRevisiones =
            $revisados;


        $this->vista(
            'revisor/dashboard',
            [
                'usuario' =>
                    $usuario,

                'resultados' =>
                    $resultados,

                'informesPendientes' =>
                    $informesPendientes,

                'historial' =>
                    $historial,

                'pendientes' =>
                    $pendientes,

                'revisados' =>
                    $revisados,

                'totalRevisiones' =>
                    $totalRevisiones
            ]
        );
    }

    public function revisar(): void
    {
        $usuario =
            $this->verificarRevisor();


        $informeId =
            (int) (
                $_GET['id']
                ?? 0
            );


        if ($informeId <= 0) {

            $_SESSION['error'] =
                'El informe solicitado no es válido.';

            $this->redireccionar(
                'revisor/dashboard'
            );
        }


        $informe =
            $this->informe
                ->obtenerInforme(
                    $informeId
                );


        if (!$informe) {

            $_SESSION['error'] =
                'No se encontró el informe.';

            $this->redireccionar(
                'revisor/dashboard'
            );
        }


        $estado =
            strtoupper(
                trim(
                    (string) (
                        $informe['estado']
                        ?? ''
                    )
                )
            );

        if ($estado === 'ENVIADO') {

            $modoLectura = false;

        } elseif ($estado === 'OBSERVADO') {

            $modoLectura = true;

        } else {

            $_SESSION['error'] =
                'Este informe todavía no está disponible para revisión.';

            $this->redireccionar(
                'revisor/dashboard'
            );
        }


        $respuestas =
            $this->informe
                ->obtenerRespuestas(
                    $informeId
                );


        $observaciones =
            $this->observacion
                ->obtenerPorInforme(
                    $informeId
                );

        $this->vista(
            'revisor/revisar',
            [
                'usuario' =>
                    $usuario,

                'informe' =>
                    $informe,

                'respuestas' =>
                    $respuestas,

                'observaciones' =>
                    $observaciones,

                'modoLectura' =>
                    $modoLectura
            ]
        );
    }

    public function observar(): void
    {
        $this->verificarRevisor();


        if (
            strtoupper(
                $_SERVER['REQUEST_METHOD']
                ?? ''
            ) !== 'POST'
        ) {

            $_SESSION['error'] =
                'La operación solicitada no es válida.';

            $this->redireccionar(
                'revisor/dashboard'
            );
        }


        $informeId =
            (int) (
                $_POST['informe_id']
                ?? 0
            );


        $texto =
            trim(
                (string) (
                    $_POST['observacion']
                    ?? ''
                )
            );


        $csrf =
            (string) (
                $_POST['csrf_token']
                ?? ''
            );


        if (
            empty($_SESSION['csrf_token'])
            ||
            !hash_equals(
                $_SESSION['csrf_token'],
                $csrf
            )
        ) {

            $_SESSION['error'] =
                'Token de seguridad inválido.';

            $this->redireccionar(
                'revisor/dashboard'
            );
        }


        if ($informeId <= 0) {

            $_SESSION['error'] =
                'El informe no es válido.';

            $this->redireccionar(
                'revisor/dashboard'
            );
        }


        $informe =
            $this->informe
                ->obtenerInforme(
                    $informeId
                );


        if (!$informe) {

            $_SESSION['error'] =
                'No se encontró el informe.';

            $this->redireccionar(
                'revisor/dashboard'
            );
        }


        $estado =
            strtoupper(
                trim(
                    (string) (
                        $informe['estado']
                        ?? ''
                    )
                )
            );

        if ($estado === 'OBSERVADO') {

            $_SESSION['error'] =
                'Este informe ya fue revisado anteriormente.';

            $this->redireccionar(
                'revisor/revisar&id='
                . $informeId
            );
        }


        if ($estado !== 'ENVIADO') {

            $_SESSION['error'] =
                'El informe todavía no está disponible para revisión.';

            $this->redireccionar(
                'revisor/dashboard'
            );
        }


        $revisorId =
            $this->revisorId();


        if ($revisorId <= 0) {

            $_SESSION['error'] =
                'No se pudo identificar al revisor.';

            $this->redireccionar(
                'login'
            );
        }

        if ($texto !== '') {

            $guardada =
                $this->observacion
                    ->crear(
                        $informeId,
                        $revisorId,
                        $texto
                    );


            if (!$guardada) {

                $_SESSION['error'] =
                    'No fue posible guardar la observación.';

                $this->redireccionar(
                    'revisor/revisar&id='
                    . $informeId
                );
            }
        }

        $revisado =
            $this->informe
                ->marcarComoRevisado(
                    $informeId,
                    $revisorId
                );


        if (!$revisado) {

            $_SESSION['error'] =
                'No fue posible finalizar la revisión.';

            $this->redireccionar(
                'revisor/revisar&id='
                . $informeId
            );
        }


        $_SESSION['success'] =
            'La revisión fue finalizada. La escuela ha sido notificada y el informe quedó bloqueado.';


        $this->redireccionar(
            'revisor/dashboard'
        );
    }

    public function historial(): void
    {
        $usuario =
            $this->verificarRevisor();


        $buscar =
            trim(
                (string) (
                    $_GET['buscar']
                    ?? ''
                )
            );


        $anio =
            trim(
                (string) (
                    $_GET['anio']
                    ?? ''
                )
            );


        $resultados =
            $this->informe
                ->informesParaRevision();


        $historial = [];


        foreach (
            $resultados as $item
        ) {

            if (
                strtoupper(
                    trim(
                        (string) (
                            $item['estado']
                            ?? ''
                        )
                    )
                ) !== 'OBSERVADO'
            ) {
                continue;
            }


            if ($buscar !== '') {

                $texto =
                    implode(
                        ' ',
                        [
                            $item['cct'] ?? '',
                            $item['escuela'] ?? '',
                            $item['entidad'] ?? '',
                            $item['municipio'] ?? ''
                        ]
                    );


                if (
                    stripos(
                        $texto,
                        $buscar
                    ) === false
                ) {
                    continue;
                }
            }


            if (
                $anio !== ''
                &&
                (string) (
                    $item['anio']
                    ?? ''
                ) !== $anio
            ) {
                continue;
            }


            $historial[] =
                $item;
        }


        $this->vista(
            'revisor/historial',
            [
                'usuario' =>
                    $usuario,

                'resultados' =>
                    $historial
            ]
        );
    }

    public function verInforme(): void
    {
        $usuario =
            $this->verificarRevisor();


        $id =
            (int) (
                $_GET['id']
                ?? 0
            );


        if ($id <= 0) {

            $_SESSION['error'] =
                'Informe inválido.';

            $this->redireccionar(
                'revisor/dashboard'
            );
        }


        $informe =
            $this->informe
                ->obtenerInforme(
                    $id
                );


        if (!$informe) {

            $_SESSION['error'] =
                'No se encontró el informe.';

            $this->redireccionar(
                'revisor/dashboard'
            );
        }

        $estado =
            strtoupper(
                trim(
                    (string) (
                        $informe['estado']
                        ?? ''
                    )
                )
            );


        if ($estado !== 'OBSERVADO') {

            $_SESSION['error'] =
                'Este informe todavía no forma parte del historial.';

            $this->redireccionar(
                'revisor/dashboard'
            );
        }


        $respuestas =
            $this->informe
                ->obtenerRespuestas(
                    $id
                );


        $observaciones =
            $this->observacion
                ->obtenerPorInforme(
                    $id
                );

        $this->vista(
            'revisor/informe',
            [
                'usuario' =>
                    $usuario,

                'informe' =>
                    $informe,

                'respuestas' =>
                    $respuestas,

                'observaciones' =>
                    $observaciones
            ]
        );
    }

    public function imprimirInforme(): void
    {
        $this->verificarRevisor();


        $id =
            (int) (
                $_GET['id']
                ?? 0
            );


        if ($id <= 0) {
            exit('Informe inválido.');
        }


        $informe =
            $this->informe
                ->obtenerInforme(
                    $id
                );


        if (!$informe) {
            exit('No se encontró el informe.');
        }


        $respuestas =
            $this->informe
                ->obtenerRespuestas(
                    $id
                );


        $observaciones =
            $this->observacion
                ->obtenerPorInforme(
                    $id
                );


        $this->vista(
            'revisor/imprimir',
            [
                'informe' =>
                    $informe,

                'respuestas' =>
                    $respuestas,

                'observaciones' =>
                    $observaciones
            ]
        );
    }

    public function index(): void
    {
        $this->redireccionar(
            'revisor/dashboard'
        );
    }
}