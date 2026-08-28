<?php

declare(strict_types=1);

use app\core\Security;


$informe =
    $informe
    ?? [];


$preguntas =
    $preguntas
    ?? [];


$respuestasPorPregunta =
    $respuestasPorPregunta
    ?? [];


$opcionesPorPregunta =
    $opcionesPorPregunta
    ?? [];


$soloLectura =
    (bool) (
        $soloLectura
        ?? false
    );

$informeId =
    (int) (
        $informe['id']
        ?? 0
    );


$tipo =
    strtoupper(
        trim(
            (string) (
                $informe['tipo']
                ?? ''
            )
        )
    );


$estado =
    strtoupper(
        trim(
            (string) (
                $informe['estado']
                ?? 'NO_INICIADO'
            )
        )
    );


$anio =
    (string) (
        $informe['anio']
        ??
        $informe['periodo_anio']
        ??
        ''
    );


$periodoId =
    (int) (
        $informe['periodo_id']
        ?? 0
    );


$nombreEscuela =
    (string) (
        $informe['escuela']
        ??
        $informe['nombre_escuela']
        ??
        ''
    );


$cct =
    (string) (
        $informe['cct']
        ?? ''
    );


$entidad =
    (string) (
        $informe['entidad']
        ?? ''
    );


$municipio =
    (string) (
        $informe['municipio']
        ?? ''
    );


$nivel =
    (string) (
        $informe['nivel']
        ?? ''
    );


switch ($tipo) {

    case 'ELABORACION':

        $titulo =
            'Elaboración del Plan';

        break;


    case 'PARCIAL':

        $titulo =
            'Informe Parcial';

        break;


    case 'FINAL':

        $titulo =
            'Informe Final';

        break;


    case 'DIAGNOSTICO':

        $titulo =
            'Diagnóstico';

        break;


    default:

        $titulo =
            'Informe';

        break;
}


if (
    in_array(
        $estado,
        [
            'ENVIADO',
            'OBSERVADO',
            'REVISADO',
            'APROBADO'
        ],
        true
    )
) {

    $soloLectura = true;
}

$mensajeEstado = '';


if (
    $estado === 'ENVIADO'
) {

    $mensajeEstado =
        'Este informe ya fue enviado y se encuentra pendiente de revisión. Puedes consultar e imprimir las respuestas.';

} elseif (
    in_array(
        $estado,
        [
            'OBSERVADO',
            'REVISADO',
            'APROBADO'
        ],
        true
    )
) {

    $mensajeEstado =
        'Este informe ya fue revisado. Puedes consultar e imprimir las respuestas, pero la captura está cerrada.';

} elseif (
    $estado === 'BORRADOR'
) {

    $mensajeEstado =
        'Este informe está guardado como borrador. Puedes continuar editándolo o enviarlo cuando esté completo.';

} elseif (
    $estado === 'NO_INICIADO'
) {

    $mensajeEstado =
        'Puedes comenzar a contestar este informe.';
}

?>


<link
    rel="stylesheet"
    href="/public/css/styles.css"
>


<div class="escuela-dashboard informe-page">


    <div class="informe-header">


        <div class="informe-header-top">

            <div class="informe-header-icon">

                <i class="fa-solid fa-file-pen"></i>

            </div>


            <div class="informe-header-content">

                <h1>
                    <?= Security::e($titulo) ?>
                </h1>

                <p>
                    Responde las preguntas correspondientes
                    a esta etapa del Plan de Mejora.
                </p>

            </div>

        </div>


        <div class="informe-header-bottom">


            <?php if ($anio !== ''): ?>

                <div class="informe-header-meta">

                    <i class="fa-regular fa-calendar"></i>

                    <span>
                        Ciclo / año:
                    </span>

                    <strong>
                        <?= Security::e($anio) ?>
                    </strong>

                </div>

            <?php endif; ?>


            <?php if ($periodoId > 0): ?>

                <div class="informe-header-meta">

                    <i class="fa-solid fa-layer-group"></i>

                    <span>
                        Periodo:
                    </span>

                    <strong>
                        <?= $periodoId ?>
                    </strong>

                </div>

            <?php endif; ?>


            <?php if ($estado !== ''): ?>

                <?php if ($estado === 'BORRADOR'): ?>

                    <span class="informe-estado informe-estado-borrador">

                        <i class="fa-solid fa-pen"></i>

                        Borrador

                    </span>


                <?php elseif ($estado === 'ENVIADO'): ?>

                    <span class="informe-estado informe-estado-enviado">

                        <i class="fa-solid fa-clock"></i>

                        En revisión

                    </span>


                <?php elseif (
                    in_array(
                        $estado,
                        [
                            'OBSERVADO',
                            'REVISADO',
                            'APROBADO'
                        ],
                        true
                    )
                ): ?>

                    <span class="informe-estado informe-estado-observado">

                        <i class="fa-solid fa-circle-check"></i>

                        Revisado

                    </span>


                <?php elseif ($estado === 'NO_INICIADO'): ?>

                    <span class="informe-estado informe-estado-iniciado">

                        <i class="fa-solid fa-circle-play"></i>

                        No iniciado

                    </span>

                <?php endif; ?>

            <?php endif; ?>


        </div>

        <div class="informe-header-actions">


            <a
                href="?url=escuela/dashboard"
                class="informe-btn informe-btn-regresar"
            >

                <i class="fa-solid fa-arrow-left"></i>

                <span>
                    Regresar
                </span>

            </a>


            <?php if (
                $soloLectura
                &&
                $informeId > 0
            ): ?>

                <a
                    href="?url=informe/imprimir&id=<?= $informeId ?>"
                    target="_blank"
                    class="informe-btn informe-btn-imprimir"
                >

                    <i class="fa-solid fa-print"></i>

                    <span>
                        Imprimir informe
                    </span>

                </a>

            <?php endif; ?>


        </div>


    </div>

    <div class="informe-escuela-resumen">


        <div>

            <strong>
                Escuela
            </strong>

            <span>
                <?= Security::e($nombreEscuela) ?>
            </span>

        </div>


        <?php if ($cct !== ''): ?>

            <div>

                <strong>
                    CCT
                </strong>

                <span>
                    <?= Security::e($cct) ?>
                </span>

            </div>

        <?php endif; ?>


        <?php if ($nivel !== ''): ?>

            <div>

                <strong>
                    Nivel
                </strong>

                <span>
                    <?= Security::e($nivel) ?>
                </span>

            </div>

        <?php endif; ?>


        <?php if ($municipio !== ''): ?>

            <div>

                <strong>
                    Municipio
                </strong>

                <span>
                    <?= Security::e($municipio) ?>
                </span>

            </div>

        <?php endif; ?>


    </div>

    <?php if (
        isset($_SESSION['success'])
        &&
        $_SESSION['success'] !== ''
    ): ?>

        <div class="pmc-alert pmc-alert-success">

            <div class="pmc-alert-icon">

                <i class="fa-solid fa-circle-check"></i>

            </div>

            <div class="pmc-alert-content">

                <?= Security::e(
                    (string) $_SESSION['success']
                ) ?>

            </div>

        </div>


        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>


    <?php if (
        isset($_SESSION['error'])
        &&
        $_SESSION['error'] !== ''
    ): ?>

        <div class="pmc-alert pmc-alert-danger">

            <div class="pmc-alert-icon">

                <i class="fa-solid fa-circle-exclamation"></i>

            </div>

            <div class="pmc-alert-content">

                <?= Security::e(
                    (string) $_SESSION['error']
                ) ?>

            </div>

        </div>


        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>


    <div class="informe-card">


        <div class="informe-card-header">

            <div class="informe-card-icon">

                <i class="fa-solid fa-clipboard-question"></i>

            </div>


            <div>

                <h3>
                    Preguntas del informe
                </h3>

                <p>
                    Las preguntas corresponden exclusivamente a
                    <?= Security::e($titulo) ?>.
                </p>

            </div>

        </div>


        <?php if ($mensajeEstado !== ''): ?>


            <?php

            $claseEstado =
                match ($estado) {

                    'ENVIADO' =>
                        'pmc-alert-success',

                    'OBSERVADO',
                    'REVISADO',
                    'APROBADO' =>
                        'pmc-alert-warning',

                    'BORRADOR' =>
                        'pmc-alert-info',

                    default =>
                        'pmc-alert-info',
                };


            $iconoEstado =
                match ($estado) {

                    'ENVIADO' =>
                        'fa-solid fa-clock',

                    'OBSERVADO',
                    'REVISADO',
                    'APROBADO' =>
                        'fa-solid fa-circle-check',

                    'BORRADOR' =>
                        'fa-solid fa-pen',

                    default =>
                        'fa-solid fa-circle-info',
                };

            ?>


            <div class="pmc-alert <?= $claseEstado ?>">

                <div class="pmc-alert-icon">

                    <i class="<?= $iconoEstado ?>"></i>

                </div>


                <div class="pmc-alert-content">

                    <?= Security::e(
                        $mensajeEstado
                    ) ?>

                </div>

            </div>

        <?php endif; ?>


        <?php if (!$preguntas): ?>


            <div class="informe-sin-preguntas">

                <i class="fa-solid fa-circle-info"></i>

                <p>
                    El administrador todavía no ha configurado
                    preguntas para esta etapa.
                </p>

            </div>


        <?php else: ?>


            <form
                method="POST"
                action="?url=informe/guardar"
                class="informe-form"
            >


                <input
                    type="hidden"
                    name="informe_id"
                    value="<?= $informeId ?>"
                >


                <input
                    type="hidden"
                    name="tipo"
                    value="<?= Security::e($tipo) ?>"
                >


                <?php if ($periodoId > 0): ?>

                    <input
                        type="hidden"
                        name="periodo_id"
                        value="<?= $periodoId ?>"
                    >

                <?php endif; ?>


                <?php foreach (
                    $preguntas as $indice => $pregunta
                ): ?>


                    <?php

                    $preguntaId =
                        (int) (
                            $pregunta['id']
                            ?? 0
                        );


                    $tipoRespuesta =
                        strtoupper(
                            trim(
                                (string) (
                                    $pregunta['tipo_respuesta']
                                    ?? 'TEXTAREA'
                                )
                            )
                        );


                    $valor =
                        $respuestasPorPregunta[
                            $preguntaId
                        ]
                        ?? '';


                    if (
                        is_array($valor)
                    ) {

                        $valor =
                            implode(
                                ',',
                                $valor
                            );
                    }


                    $valor =
                        (string) $valor;


                    $opciones =
                        $opcionesPorPregunta[
                            $preguntaId
                        ]
                        ?? [];


                    $obligatoria =
                        !empty(
                            $pregunta['obligatoria']
                        );

                    ?>


                    <div class="pmc-pregunta-card">


                        <div class="pmc-pregunta-header">


                            <div class="pmc-pregunta-numero">

                                <?= $indice + 1 ?>

                            </div>


                            <div class="pmc-pregunta-texto">

                                <label>

                                    <?= Security::e(
                                        (string) (
                                            $pregunta['pregunta']
                                            ?? ''
                                        )
                                    ) ?>


                                    <?php if ($obligatoria): ?>

                                        <span class="pmc-pregunta-obligatoria">
                                            *
                                        </span>

                                    <?php endif; ?>

                                </label>

                            </div>

                        </div>


                        <?php if (
                            $tipoRespuesta === 'TEXTO'
                        ): ?>


                            <input
                                type="text"
                                name="respuesta[<?= $preguntaId ?>]"
                                value="<?= Security::e($valor) ?>"
                                class="form-control"
                                <?= $soloLectura ? 'disabled' : '' ?>
                                <?= $obligatoria ? 'required' : '' ?>
                            >


                        <?php elseif (
                            $tipoRespuesta === 'TEXTAREA'
                        ): ?>


                            <textarea
                                name="respuesta[<?= $preguntaId ?>]"
                                rows="5"
                                class="form-control"
                                <?= $soloLectura ? 'disabled' : '' ?>
                                <?= $obligatoria ? 'required' : '' ?>
                            ><?= Security::e($valor) ?></textarea>


                        <?php elseif (
                            $tipoRespuesta === 'NUMERO'
                        ): ?>


                            <input
                                type="number"
                                name="respuesta[<?= $preguntaId ?>]"
                                value="<?= Security::e($valor) ?>"
                                class="form-control"
                                <?= $soloLectura ? 'disabled' : '' ?>
                                <?= $obligatoria ? 'required' : '' ?>
                            >


                        <?php elseif (
                            $tipoRespuesta === 'FECHA'
                        ): ?>


                            <input
                                type="date"
                                name="respuesta[<?= $preguntaId ?>]"
                                value="<?= Security::e($valor) ?>"
                                class="form-control"
                                <?= $soloLectura ? 'disabled' : '' ?>
                                <?= $obligatoria ? 'required' : '' ?>
                            >


                        <?php elseif (
                            $tipoRespuesta === 'SI_NO'
                        ): ?>


                            <div class="pmc-opciones-horizontal">


                                <label class="pmc-opcion">

                                    <input
                                        type="radio"
                                        name="respuesta[<?= $preguntaId ?>]"
                                        value="SI"
                                        <?= $valor === 'SI' ? 'checked' : '' ?>
                                        <?= $soloLectura ? 'disabled' : '' ?>
                                        <?= $obligatoria ? 'required' : '' ?>
                                    >

                                    <span>
                                        Sí
                                    </span>

                                </label>


                                <label class="pmc-opcion">

                                    <input
                                        type="radio"
                                        name="respuesta[<?= $preguntaId ?>]"
                                        value="NO"
                                        <?= $valor === 'NO' ? 'checked' : '' ?>
                                        <?= $soloLectura ? 'disabled' : '' ?>
                                    >

                                    <span>
                                        No
                                    </span>

                                </label>


                            </div>


                        <?php elseif (
                            $tipoRespuesta === 'SELECT'
                        ): ?>


                            <select
                                name="respuesta[<?= $preguntaId ?>]"
                                class="form-control"
                                <?= $soloLectura ? 'disabled' : '' ?>
                                <?= $obligatoria ? 'required' : '' ?>
                            >

                                <option value="">
                                    Selecciona una opción
                                </option>


                                <?php foreach (
                                    $opciones as $opcion
                                ): ?>


                                    <?php

                                    $textoOpcion =
                                        (string) (
                                            $opcion['opcion']
                                            ?? ''
                                        );

                                    ?>


                                    <option
                                        value="<?= Security::e($textoOpcion) ?>"
                                        <?= $valor === $textoOpcion ? 'selected' : '' ?>
                                    >

                                        <?= Security::e(
                                            $textoOpcion
                                        ) ?>

                                    </option>


                                <?php endforeach; ?>

                            </select>


                        <?php elseif (
                            $tipoRespuesta === 'RADIO'
                        ): ?>


                            <div class="pmc-opciones">


                                <?php foreach (
                                    $opciones as $opcion
                                ): ?>


                                    <?php

                                    $textoOpcion =
                                        (string) (
                                            $opcion['opcion']
                                            ?? ''
                                        );

                                    ?>


                                    <label class="pmc-opcion">


                                        <input
                                            type="radio"
                                            name="respuesta[<?= $preguntaId ?>]"
                                            value="<?= Security::e($textoOpcion) ?>"
                                            <?= $valor === $textoOpcion ? 'checked' : '' ?>
                                            <?= $soloLectura ? 'disabled' : '' ?>
                                            <?= $obligatoria ? 'required' : '' ?>
                                        >


                                        <span>
                                            <?= Security::e(
                                                $textoOpcion
                                            ) ?>
                                        </span>


                                    </label>


                                <?php endforeach; ?>


                            </div>


                        <?php elseif (
                            $tipoRespuesta === 'CHECKBOX'
                        ): ?>


                            <?php

                            $valoresCheckbox =
                                array_filter(
                                    array_map(
                                        'trim',
                                        explode(
                                            ',',
                                            $valor
                                        )
                                    )
                                );

                            ?>


                            <div class="pmc-opciones">


                                <?php foreach (
                                    $opciones as $opcion
                                ): ?>


                                    <?php

                                    $textoOpcion =
                                        (string) (
                                            $opcion['opcion']
                                            ?? ''
                                        );

                                    ?>


                                    <label class="pmc-opcion">


                                        <input
                                            type="checkbox"
                                            name="respuesta[<?= $preguntaId ?>][]"
                                            value="<?= Security::e($textoOpcion) ?>"
                                            <?= in_array(
                                                $textoOpcion,
                                                $valoresCheckbox,
                                                true
                                            ) ? 'checked' : '' ?>
                                            <?= $soloLectura ? 'disabled' : '' ?>
                                        >


                                        <span>
                                            <?= Security::e(
                                                $textoOpcion
                                            ) ?>
                                        </span>


                                    </label>


                                <?php endforeach; ?>


                            </div>


                        <?php else: ?>


                            <textarea
                                name="respuesta[<?= $preguntaId ?>]"
                                rows="5"
                                class="form-control"
                                <?= $soloLectura ? 'disabled' : '' ?>
                            ><?= Security::e($valor) ?></textarea>


                        <?php endif; ?>


                    </div>


                <?php endforeach; ?>


                <?php if (!$soloLectura): ?>


                    <div class="informe-acciones">


                        <button
                            type="submit"
                            name="accion"
                            value="guardar"
                            class="informe-btn informe-btn-borrador"
                        >

                            <i class="fa-solid fa-floppy-disk"></i>

                            <span>
                                Guardar borrador
                            </span>

                        </button>


                        <button
                            type="submit"
                            name="accion"
                            value="enviar"
                            class="informe-btn informe-btn-enviar"
                            onclick="
                                return confirm(
                                    '¿Estás seguro de enviar este informe? Después de enviarlo ya no podrás modificarlo.'
                                );
                            "
                        >

                            <i class="fa-solid fa-paper-plane"></i>

                            <span>
                                Enviar informe
                            </span>

                        </button>


                    </div>


                <?php else: ?>


                    <div class="informe-bloqueado">


                        <div class="informe-bloqueado-icon">

                            <i class="fa-solid fa-lock"></i>

                        </div>


                        <div>


                            <strong>

                                <?=
                                    in_array(
                                        $estado,
                                        [
                                            'OBSERVADO',
                                            'REVISADO',
                                            'APROBADO'
                                        ],
                                        true
                                    )
                                    ? 'Informe revisado'
                                    : 'Informe en revisión'
                                ?>

                            </strong>


                            <p>

                                Este informe puede consultarse,
                                pero sus respuestas ya no pueden modificarse.

                            </p>


                            <?php if ($informeId > 0): ?>


                                <a
                                    href="?url=informe/imprimir&id=<?= $informeId ?>"
                                    target="_blank"
                                    class="informe-btn informe-btn-imprimir"
                                >

                                    <i class="fa-solid fa-print"></i>

                                    Imprimir informe

                                </a>


                            <?php endif; ?>


                        </div>


                    </div>


                <?php endif; ?>


            </form>


        <?php endif; ?>


    </div>


</div>