<?php

declare(strict_types=1);

use app\core\Security;

$etapas = $etapas ?? [];

if (!is_array($etapas)) {
    $etapas = [];
}


$etapasUnicas = [];

foreach ($etapas as $etapa) {

    if (!is_array($etapa)) {
        continue;
    }

    $tipo = strtoupper(
        trim(
            (string) (
                $etapa['tipo']
                ?? ''
            )
        )
    );

    $periodoId = (int) (
        $etapa['periodo_id']
        ?? $etapa['id']
        ?? 0
    );

    $anio = (string) (
        $etapa['anio']
        ?? ''
    );

    $fechaInicio = (string) (
        $etapa['fecha_inicio']
        ?? ''
    );

    $fechaFin = (string) (
        $etapa['fecha_fin']
        ?? ''
    );


    if ($periodoId > 0) {

        $clave =
            'periodo_' . $periodoId;

    } else {

        $clave =
            $tipo
            . '_'
            . $anio
            . '_'
            . $fechaInicio
            . '_'
            . $fechaFin;
    }


    if (isset($etapasUnicas[$clave])) {
        continue;
    }


    $etapasUnicas[$clave] = $etapa;
}


$etapas = array_values(
    $etapasUnicas
);

?>


<div class="escuela-dashboard plan-page">


    <div class="welcome-card">

        <div class="plan-titulo">

            <i class="fa-solid fa-list-check"></i>

            <h1>
                Etapas del Plan de Mejora
            </h1>

        </div>


        <p>
            Cada etapa contiene sus propias preguntas
            y periodo de captura.
        </p>


        <div class="plan-header-actions">

            <a
                href="?url=escuela/dashboard"
                class="btn-continuar plan-btn-regresar"
            >

                <i class="fa-solid fa-house"></i>

                Regresar al inicio

            </a>

        </div>

    </div>


    <div class="datos-card">


        <?php if (empty($etapas)): ?>


            <div class="pmc-alert pmc-alert-warning">

                <i class="fa-solid fa-circle-info"></i>

                <span>
                    Actualmente no hay etapas habilitadas.
                </span>

            </div>


        <?php else: ?>


            <?php foreach ($etapas as $etapa): ?>


                <?php


                $tipo =
                    strtoupper(
                        trim(
                            (string) (
                                $etapa['tipo']
                                ?? ''
                            )
                        )
                    );


                $periodoId =
                    (int) (
                        $etapa['periodo_id']
                        ?? $etapa['id']
                        ?? 0
                    );


                $anio =
                    (string) (
                        $etapa['anio']
                        ?? ''
                    );


                $fechaInicio =
                    $etapa['fecha_inicio']
                    ?? null;


                $fechaFin =
                    $etapa['fecha_fin']
                    ?? null;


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


                $estadoCaptura =
                    strtoupper(
                        trim(
                            (string) (
                                $etapa['estado_captura']
                                ?? ''
                            )
                        )
                    );



                $disponible =
                    !empty(
                        $etapa['disponible']
                    );


                switch ($tipo) {

                    case 'ELABORACION':

                        $nombreEtapa =
                            'Elaboración del Plan';

                        $descripcion =
                            'Captura la información correspondiente a la elaboración del Plan de Mejora.';

                        $icono =
                            'fa-file-pen';

                        break;


                    case 'PARCIAL':

                        $nombreEtapa =
                            'Informe Parcial';

                        $descripcion =
                            'Captura la información correspondiente al informe parcial del Plan de Mejora.';

                        $icono =
                            'fa-file-lines';

                        break;


                    case 'FINAL':

                        $nombreEtapa =
                            'Informe Final';

                        $descripcion =
                            'Captura la información correspondiente al informe final del Plan de Mejora.';

                        $icono =
                            'fa-file-circle-check';

                        break;


                    default:

                        $nombreEtapa =
                            $tipo !== ''
                                ? $tipo
                                : 'Etapa';


                        $descripcion =
                            'Captura la información correspondiente a esta etapa.';


                        $icono =
                            'fa-file';

                        break;
                }


                $fechaInicioTexto =
                    'No configurada';


                if (
                    !empty($fechaInicio)
                    &&
                    strtotime(
                        (string) $fechaInicio
                    ) !== false
                ) {

                    $fechaInicioTexto =
                        date(
                            'd/m/Y',
                            strtotime(
                                (string) $fechaInicio
                            )
                        );
                }


                $fechaFinTexto =
                    'No configurada';


                if (
                    !empty($fechaFin)
                    &&
                    strtotime(
                        (string) $fechaFin
                    ) !== false
                ) {

                    $fechaFinTexto =
                        date(
                            'd/m/Y',
                            strtotime(
                                (string) $fechaFin
                            )
                        );
                }


                $estado =
                    'NO_DISPONIBLE';



                if (
                    $estadoInforme === 'ENVIADO'
                ) {

                    $estado =
                        'EN_REVISION';
                }


                elseif (
                    $estadoInforme === 'OBSERVADO'
                ) {

                    $estado =
                        'REVISADO';
                }



                elseif (
                    $estadoInforme === 'BORRADOR'
                    ||
                    $estadoInforme === 'EN_PROCESO'
                ) {

                    if (
                        $disponible
                        ||
                        $estadoCaptura === 'DISPONIBLE'
                    ) {

                        $estado =
                            'BORRADOR';

                    } else {

                        if (
                            $estadoCaptura === 'VENCIDO'
                        ) {

                            $estado =
                                'FINALIZADA';

                        } elseif (
                            $estadoCaptura === 'CERRADO'
                        ) {

                            $estado =
                                'CERRADA';

                        } else {

                            $estado =
                                'BORRADOR_BLOQUEADO';
                        }
                    }
                }


                else {

                    if (
                        $disponible
                        ||
                        $estadoCaptura === 'DISPONIBLE'
                    ) {

                        $estado =
                            'DISPONIBLE';

                    } elseif (
                        $estadoCaptura === 'PROGRAMADO'
                    ) {

                        $estado =
                            'PROXIMA';

                    } elseif (
                        $estadoCaptura === 'VENCIDO'
                    ) {

                        $estado =
                            'FINALIZADA';

                    } elseif (
                        $estadoCaptura === 'CERRADO'
                    ) {

                        $estado =
                            'CERRADA';

                    } elseif (
                        $estadoCaptura === 'NO_CONFIGURADO'
                    ) {

                        $estado =
                            'NO_CONFIGURADO';

                    } else {

                        $estado =
                            'NO_DISPONIBLE';
                    }
                }



                $urlCaptura =
                    '/?url=informe/captura'
                    . '&tipo='
                    . urlencode(
                        $tipo
                    );


                if ($periodoId > 0) {

                    $urlCaptura .=
                        '&periodo='
                        . $periodoId;
                }



                $urlVerInforme =
                    '/?url=informe/ver'
                    . '&id='
                    . $informeId;


                $mensajeInforme =
                    (string) (
                        $etapa['mensaje_informe']
                        ?? ''
                    );

                ?>



                <div class="pmc-etapa-card">


                    <div class="pmc-etapa-icon">

                        <i
                            class="fa-solid <?= Security::e($icono) ?>"
                        ></i>

                    </div>


                    <div class="pmc-etapa-info">


                        <h2>

                            <?= Security::e(
                                $nombreEtapa
                            ) ?>

                        </h2>


                        <div class="pmc-etapa-anio">

                            Ciclo / año:

                            <strong>

                                <?= Security::e(
                                    $anio
                                ) ?>

                            </strong>

                        </div>


                        <p class="pmc-etapa-descripcion">

                            <?= Security::e(
                                $descripcion
                            ) ?>

                        </p>



                        <div class="pmc-etapa-fechas">


                            <div>

                                <span>

                                    <i
                                        class="fa-regular fa-calendar"
                                    ></i>

                                    Fecha de apertura

                                </span>


                                <strong>

                                    <?= Security::e(
                                        $fechaInicioTexto
                                    ) ?>

                                </strong>

                            </div>



                            <div>

                                <span>

                                    <i
                                        class="fa-regular fa-calendar-xmark"
                                    ></i>

                                    Fecha de cierre

                                </span>


                                <strong>

                                    <?= Security::e(
                                        $fechaFinTexto
                                    ) ?>

                                </strong>

                            </div>


                        </div>

                    </div>



                    <div class="pmc-etapa-accion">


                        <?php if (
                            $estado === 'DISPONIBLE'
                        ): ?>


                            <div class="pmc-estado disponible">

                                <i
                                    class="fa-solid fa-circle-check"
                                ></i>

                                Disponible

                            </div>


                            <div class="pmc-rango">

                                Disponible del

                                <strong>

                                    <?= Security::e(
                                        $fechaInicioTexto
                                    ) ?>

                                </strong>

                                al

                                <strong>

                                    <?= Security::e(
                                        $fechaFinTexto
                                    ) ?>

                                </strong>

                            </div>


                            <a
                                href="<?= Security::e(
                                    $urlCaptura
                                ) ?>"
                                class="btn-continuar"
                            >

                                <i
                                    class="fa-solid fa-arrow-right"
                                ></i>

                                Contestar preguntas

                            </a>


                        <?php elseif (
                            $estado === 'BORRADOR'
                        ): ?>


                            <div class="pmc-estado disponible">

                                <i
                                    class="fa-solid fa-pen"
                                ></i>

                                Borrador

                            </div>


                            <div class="pmc-rango">

                                El informe está en proceso de captura.

                            </div>


                            <a
                                href="<?= Security::e(
                                    $urlCaptura
                                ) ?>"
                                class="btn-continuar"
                            >

                                <i
                                    class="fa-solid fa-arrow-right"
                                ></i>

                                Continuar captura

                            </a>


                        <?php elseif (
                            $estado === 'EN_REVISION'
                        ): ?>


                            <div class="pmc-estado proxima">

                                <i
                                    class="fa-solid fa-clock"
                                ></i>

                                En revisión

                            </div>


                            <div class="pmc-rango">

                                El informe fue enviado
                                y está pendiente de revisión.

                            </div>


                            <?php if ($informeId > 0): ?>

                                <a
                                    href="<?= Security::e(
                                        $urlVerInforme
                                    ) ?>"
                                    class="btn-continuar"
                                >

                                    <i
                                        class="fa-solid fa-eye"
                                    ></i>

                                    Ver informe

                                </a>

                            <?php endif; ?>


                        <?php elseif (
                            $estado === 'REVISADO'
                        ): ?>


                            <div class="pmc-estado disponible">

                                <i
                                    class="fa-solid fa-circle-check"
                                ></i>

                                Revisado

                            </div>


                            <div class="pmc-rango">

                                El informe ya fue revisado.
                                La captura está cerrada.

                            </div>


                            <?php if ($informeId > 0): ?>

                                <a
                                    href="<?= Security::e(
                                        $urlVerInforme
                                    ) ?>"
                                    class="btn-continuar"
                                >

                                    <i
                                        class="fa-solid fa-eye"
                                    ></i>

                                    Ver informe

                                </a>

                            <?php endif; ?>


                        <?php elseif (
                            $estado === 'PROXIMA'
                        ): ?>


                            <div class="pmc-estado proxima">

                                <i
                                    class="fa-solid fa-clock"
                                ></i>

                                Próximamente

                            </div>


                            <div class="pmc-rango">

                                Se habilitará el

                                <strong>

                                    <?= Security::e(
                                        $fechaInicioTexto
                                    ) ?>

                                </strong>

                            </div>


                        <?php elseif (
                            $estado === 'FINALIZADA'
                        ): ?>


                            <div class="pmc-estado finalizada">

                                <i
                                    class="fa-solid fa-calendar-xmark"
                                ></i>

                                Periodo finalizado

                            </div>


                            <div class="pmc-rango">

                                La captura terminó el

                                <strong>

                                    <?= Security::e(
                                        $fechaFinTexto
                                    ) ?>

                                </strong>

                            </div>


                            <?php if ($informeId > 0): ?>

                                <a
                                    href="<?= Security::e(
                                        $urlVerInforme
                                    ) ?>"
                                    class="btn-continuar"
                                >

                                    <i
                                        class="fa-solid fa-eye"
                                    ></i>

                                    Ver informe

                                </a>

                            <?php endif; ?>


                        <?php elseif (
                            $estado === 'CERRADA'
                        ): ?>


                            <div class="pmc-estado cerrada">

                                <i
                                    class="fa-solid fa-lock"
                                ></i>

                                Etapa cerrada

                            </div>


                            <?php if ($informeId > 0): ?>

                                <div class="pmc-rango">

                                    El periodo se encuentra cerrado.

                                </div>


                                <a
                                    href="<?= Security::e(
                                        $urlVerInforme
                                    ) ?>"
                                    class="btn-continuar"
                                >

                                    <i
                                        class="fa-solid fa-eye"
                                    ></i>

                                    Ver informe

                                </a>

                            <?php endif; ?>


                        <?php elseif (
                            $estado === 'NO_CONFIGURADO'
                        ): ?>


                            <div class="pmc-estado no-disponible">

                                <i
                                    class="fa-solid fa-gear"
                                ></i>

                                No configurado

                            </div>


                            <div class="pmc-rango">

                                El periodo todavía no ha sido configurado.

                            </div>


                        <?php elseif (
                            $estado === 'BORRADOR_BLOQUEADO'
                        ): ?>


                            <div class="pmc-estado cerrada">

                                <i
                                    class="fa-solid fa-lock"
                                ></i>

                                Captura cerrada

                            </div>


                            <div class="pmc-rango">

                                El informe existe, pero el periodo
                                ya no permite modificaciones.

                            </div>


                            <?php if ($informeId > 0): ?>

                                <a
                                    href="<?= Security::e(
                                        $urlVerInforme
                                    ) ?>"
                                    class="btn-continuar"
                                >

                                    <i
                                        class="fa-solid fa-eye"
                                    ></i>

                                    Ver informe

                                </a>

                            <?php endif; ?>


                        <?php else: ?>


                            <div class="pmc-estado no-disponible">

                                <i
                                    class="fa-solid fa-circle-question"
                                ></i>

                                No disponible

                            </div>


                            <?php if (
                                $mensajeInforme !== ''
                            ): ?>

                                <div class="pmc-rango">

                                    <?= Security::e(
                                        $mensajeInforme
                                    ) ?>

                                </div>

                            <?php endif; ?>


                        <?php endif; ?>


                    </div>


                </div>


            <?php endforeach; ?>


        <?php endif; ?>


    </div>

</div>