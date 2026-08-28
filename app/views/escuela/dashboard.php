<?php

declare(strict_types=1);

use app\core\Security;


$nombre =
    $nombre
    ?? ($escuela['nombre'] ?? '');

$cct =
    $cct
    ?? ($escuela['cct'] ?? '');

$entidad =
    $entidad
    ?? ($escuela['entidad'] ?? '');

$municipio =
    $municipio
    ?? ($escuela['municipio'] ?? '');

$nivel =
    $nivel
    ?? ($escuela['nivel'] ?? '');

$telefono =
    $telefono
    ?? ($escuela['telefono'] ?? '');

$correo =
    $correo
    ?? ($escuela['correo'] ?? '');

$direccion =
    $direccion
    ?? ($escuela['direccion'] ?? '');



$estadoDiagnostico =
    strtoupper(
        trim(
            (string) (
                $estadoDiagnostico
                ?? $escuela['diagnostico_estado']
                ?? 'NO_INICIADO'
            )
        )
    );


$diagnosticoCompletado =
    in_array(
        $estadoDiagnostico,
        [
            'ENVIADO',
            'OBSERVADO'
        ],
        true
    );


$success =
    (string) (
        $_SESSION['success']
        ?? ''
    );

$error =
    (string) (
        $_SESSION['error']
        ?? ''
    );


unset(
    $_SESSION['success'],
    $_SESSION['error']
);

?>


<div class="escuela-dashboard">


    <nav class="pmc-menu">

        <div class="pmc-menu-brand">

            <i class="fa-solid fa-house"></i>

            <span>
                Panel de escuela
            </span>

        </div>


        <div class="pmc-menu-links">


            <a
                href="?url=escuela/dashboard"
                class="pmc-menu-link active"
            >

                <i class="fa-solid fa-house"></i>

                <span>
                    Inicio
                </span>

            </a>


            <a
                href="?url=escuela/actualizar"
                class="pmc-menu-link"
            >

                <i class="fa-solid fa-school"></i>

                <span>
                    Actualizar datos
                </span>

            </a>


            <?php if ($diagnosticoCompletado): ?>


                <a
                    href="?url=plan"
                    class="pmc-menu-link"
                >

                    <i class="fa-solid fa-list-check"></i>

                    <span>
                        Plan de mejora
                    </span>

                </a>


                <a
                    href="?url=informe/historial"
                    class="pmc-menu-link"
                >

                    <i class="fa-solid fa-clock-rotate-left"></i>

                    <span>
                        Historial
                    </span>

                </a>

            <?php else: ?>


                <a
                    href="?url=informe/captura&tipo=DIAGNOSTICO"
                    class="pmc-menu-link"
                >

                    <i class="fa-solid fa-clipboard-question"></i>

                    <span>
                        Diagnóstico
                    </span>

                </a>

            <?php endif; ?>


        </div>

    </nav>


    <?php if ($success !== ''): ?>

        <div class="pmc-alert pmc-alert-success">

            <i class="fa-solid fa-circle-check"></i>

            <span>
                <?= Security::e($success) ?>
            </span>

        </div>

    <?php endif; ?>


    <?php if ($error !== ''): ?>

        <div class="pmc-alert pmc-alert-error">

            <i class="fa-solid fa-circle-exclamation"></i>

            <span>
                <?= Security::e($error) ?>
            </span>

        </div>

    <?php endif; ?>


    <div class="welcome-card">

        <h1>
            ¡Bienvenido!
        </h1>

        <p>
            <?= Security::e($nombre) ?>
        </p>

    </div>


    <?php if (!$diagnosticoCompletado): ?>

        <div
            class="pmc-alert pmc-alert-warning"
            style="
                margin-bottom: 25px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
                flex-wrap: wrap;
            "
        >

            <div
                style="
                    display: flex;
                    align-items: center;
                    gap: 15px;
                "
            >

                <i
                    class="fa-solid fa-clipboard-question"
                    style="font-size: 28px;"
                ></i>


                <div>

                    <?php if ($estadoDiagnostico === 'BORRADOR'): ?>

                        <strong>
                            Diagnóstico en borrador
                        </strong>

                        <div>
                            El diagnóstico tiene respuestas guardadas.
                            Puede continuar contestándolo antes de enviarlo.
                        </div>

                    <?php else: ?>

                        <strong>
                            Diagnóstico inicial pendiente
                        </strong>

                        <div>
                            Antes de comenzar con el
                            Plan de Mejora Continua,
                            debe contestar el diagnóstico inicial.
                        </div>

                    <?php endif; ?>

                </div>

            </div>


            <a
                href="?url=informe/captura&tipo=DIAGNOSTICO"
                class="btn-continuar"
            >

                <i class="fa-solid fa-arrow-right"></i>

                <?= $estadoDiagnostico === 'BORRADOR'
                    ? 'Continuar diagnóstico'
                    : 'Contestar diagnóstico'
                ?>

            </a>

        </div>

    <?php endif; ?>


    <?php if ($diagnosticoCompletado): ?>

        <div
            class="pmc-alert pmc-alert-success"
            style="
                margin-bottom: 25px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
                flex-wrap: wrap;
            "
        >

            <div
                style="
                    display: flex;
                    align-items: center;
                    gap: 15px;
                "
            >

                <i
                    class="fa-solid fa-circle-check"
                    style="font-size: 28px;"
                ></i>


                <div>

                    <strong>
                        Diagnóstico contestado
                    </strong>


                    <div>

                        <?php if (
                            $estadoDiagnostico === 'OBSERVADO'
                        ): ?>

                            El diagnóstico fue revisado por
                            el revisor y se encuentra cerrado.

                        <?php else: ?>

                            El diagnóstico fue enviado correctamente
                            y se encuentra bloqueado para edición.

                        <?php endif; ?>

                    </div>

                </div>

            </div>


            <a
                href="?url=plan"
                class="btn-continuar"
            >

                <i class="fa-solid fa-list-check"></i>

                Continuar con el PMC

            </a>

        </div>

    <?php endif; ?>


    <div class="datos-card">


        <div class="datos-card-header">

            <div class="datos-icon">

                <i class="fa-solid fa-school"></i>

            </div>


            <div>

                <h3>
                    Datos de la escuela
                </h3>

                <p>
                    Información institucional registrada
                </p>

            </div>

        </div>


        <div class="tabla-wrapper">

            <table class="tabla-datos">

                <tbody>

                    <tr>

                        <th>
                            CCT
                        </th>

                        <td>
                            <?= Security::e($cct) ?>
                        </td>

                    </tr>


                    <tr>

                        <th>
                            Nombre de la escuela
                        </th>

                        <td>
                            <?= Security::e($nombre) ?>
                        </td>

                    </tr>


                    <tr>

                        <th>
                            Entidad
                        </th>

                        <td>
                            <?= Security::e($entidad) ?>
                        </td>

                    </tr>


                    <tr>

                        <th>
                            Municipio
                        </th>

                        <td>
                            <?= Security::e($municipio) ?>
                        </td>

                    </tr>


                    <tr>

                        <th>
                            Nivel
                        </th>

                        <td>
                            <?= Security::e($nivel) ?>
                        </td>

                    </tr>


                    <tr>

                        <th>
                            Teléfono
                        </th>

                        <td>
                            <?= Security::e($telefono) ?>
                        </td>

                    </tr>


                    <tr>

                        <th>
                            Correo electrónico
                        </th>

                        <td>
                            <?= Security::e($correo) ?>
                        </td>

                    </tr>


                    <tr>

                        <th>
                            Dirección
                        </th>

                        <td>
                            <?= Security::e($direccion) ?>
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>


        <div class="acciones">


            <a
                href="?url=escuela/actualizar"
                class="btn-actualizar"
            >

                <i class="fa-solid fa-pen-to-square"></i>

                Actualizar datos

            </a>


            <?php if (!$diagnosticoCompletado): ?>

                <a
                    href="?url=informe/captura&tipo=DIAGNOSTICO"
                    class="btn-continuar"
                >

                    <i class="fa-solid fa-clipboard-question"></i>

                    <?= $estadoDiagnostico === 'BORRADOR'
                        ? 'Continuar diagnóstico'
                        : 'Contestar diagnóstico'
                    ?>

                </a>

            <?php else: ?>

                <a
                    href="?url=plan"
                    class="btn-continuar"
                >

                    <i class="fa-solid fa-list-check"></i>

                    Continuar con el PMC

                </a>

            <?php endif; ?>


        </div>


    </div>


</div>