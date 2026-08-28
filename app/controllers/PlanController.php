<?php

declare(strict_types=1);

namespace app\controllers;

use app\core\Controller;
use app\core\Middleware;
use app\models\PlanMejora;
use app\models\Escuela;

class PlanController extends Controller
{
    private PlanMejora $plan;

    private Escuela $escuela;

    public function __construct()
    {
        Middleware::escuela();

        $this->plan =
            new PlanMejora();

        $this->escuela =
            new Escuela();
    }

    public function index(): void
    {
        $escuelaId =
            (int) (
                $_SESSION['escuela_id']
                ?? 0
            );


        if ($escuelaId <= 0) {

            $this->redirect(
                'home'
            );

            return;
        }

        $escuela =
            $this->escuela->buscarPorId(
                $escuelaId
            );


        if (!$escuela) {

            $_SESSION['error'] =
                'No se encontró la información de la escuela.';

            $this->redirect(
                'home'
            );

            return;
        }

        $etapas =
            $this->plan->etapasDisponibles(
                $escuelaId
            );


        $elaboracion = null;

        $parcial = null;

        $final = null;


        foreach ($etapas as $etapa) {

            $tipo =
                strtoupper(
                    trim(
                        (string) (
                            $etapa['tipo']
                            ?? ''
                        )
                    )
                );


            if ($tipo === 'ELABORACION') {

                $elaboracion =
                    $etapa;
            }


            if ($tipo === 'PARCIAL') {

                $parcial =
                    $etapa;
            }


            if ($tipo === 'FINAL') {

                $final =
                    $etapa;
            }
        }

        $this->view(
            'plan/index',
            [
                'escuela' =>
                    $escuela,

                'etapas' =>
                    $etapas,

                'elaboracion' =>
                    $elaboracion,

                'parcial' =>
                    $parcial,

                'final' =>
                    $final
            ]
        );
    }

    public function entrar(): void
    {
        $escuelaId =
            (int) (
                $_SESSION['escuela_id']
                ?? 0
            );


        if ($escuelaId <= 0) {

            $this->redirect(
                'home'
            );

            return;
        }

        $periodoId =
            (int) (
                $_GET['periodo']
                ?? 0
            );


        if ($periodoId <= 0) {

            $_SESSION['error'] =
                'El periodo seleccionado no es válido.';

            $this->redirect(
                'plan'
            );

            return;
        }

        $etapas =
            $this->plan->etapasDisponibles(
                $escuelaId
            );


        $etapa = null;


        foreach ($etapas as $item) {

            if (
                (int) (
                    $item['periodo_id']
                    ?? 0
                )
                === $periodoId
            ) {

                $etapa =
                    $item;

                break;
            }
        }


        if (!$etapa) {

            $_SESSION['error'] =
                'La etapa seleccionada no existe.';

            $this->redirect(
                'plan'
            );

            return;
        }

        $tipo =
            strtoupper(
                trim(
                    (string) (
                        $etapa['tipo']
                        ?? ''
                    )
                )
            );


        if (
            !in_array(
                $tipo,
                [
                    'ELABORACION',
                    'PARCIAL',
                    'FINAL'
                ],
                true
            )
        ) {

            $_SESSION['error'] =
                'La etapa seleccionada no es válida.';

            $this->redirect(
                'plan'
            );

            return;
        }

        $informeId =
            (int) (
                $etapa['informe_id']
                ?? 0
            );


        $estadoInforme =
            strtoupper(
                trim(
                    (string) (
                        $etapa['informe_estado']
                        ?? ''
                    )
                )
            );

        if (
            $informeId > 0
            &&
            $estadoInforme === 'ENVIADO'
        ) {

            $this->redirect(
                'informe/ver&id='
                . $informeId
            );

            return;
        }

        if (
            $informeId > 0
            &&
            in_array(
                $estadoInforme,
                [
                    'OBSERVADO',
                    'REVISADO',
                    'APROBADO'
                ],
                true
            )
        ) {

            $this->redirect(
                'informe/ver&id='
                . $informeId
            );

            return;
        }

        $disponible =
            $this->plan->periodoDisponible(
                $periodoId,
                $tipo
            );


        if (!$disponible) {

            $hoy =
                date('Y-m-d');


            $fechaInicio =
                $etapa['fecha_inicio']
                ?? null;


            $fechaFin =
                $etapa['fecha_fin']
                ?? null;


            $estadoPeriodo =
                strtoupper(
                    trim(
                        (string) (
                            $etapa['periodo_estado']
                            ?? ''
                        )
                    )
                );


            if (
                $estadoPeriodo !== 'ABIERTO'
            ) {

                $_SESSION['error'] =
                    'Esta etapa se encuentra cerrada.';

            } elseif (
                $fechaInicio !== null
                &&
                $fechaInicio !== ''
                &&
                $hoy < $fechaInicio
            ) {

                $_SESSION['error'] =
                    'Esta etapa todavía no está habilitada.';

            } elseif (
                $fechaFin !== null
                &&
                $fechaFin !== ''
                &&
                $hoy > $fechaFin
            ) {

                $_SESSION['error'] =
                    'El periodo de esta etapa ya terminó.';

            } else {

                $_SESSION['error'] =
                    'Esta etapa no está disponible actualmente.';
            }


            $this->redirect(
                'plan'
            );

            return;
        }

        if ($informeId <= 0) {

            $informeId =
                $this->plan->crear(
                    $escuelaId,
                    $periodoId,
                    $tipo
                );
        }


        if ($informeId <= 0) {

            $_SESSION['error'] =
                'No fue posible iniciar el informe.';

            $this->redirect(
                'plan'
            );

            return;
        }

        $this->redirect(
            'informe/captura&periodo='
            . $periodoId
            . '&tipo='
            . urlencode($tipo)
        );

        return;
    }
}