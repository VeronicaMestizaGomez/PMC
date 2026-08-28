<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuario = $_SESSION['usuario'] ?? null;

?>

<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Panel de Administrador | Plan de Mejora Continua
    </title>


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >



    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >


    <link
        rel="stylesheet"
        href="/public/css/styles.css"
    >

</head>


<body>


<header class="header">

    <div class="logo">

        <img
            src="/public/img/Logo.png"
            alt="Logo PMC"
        >

        <div>

            <h2>
                Plan de Mejora Continua
            </h2>

        </div>

    </div>


    <?php if ($usuario): ?>

        <div class="usuario-header">

            <span>

                <i class="fa-solid fa-user-shield"></i>

                <?= htmlspecialchars(
                    (string) $usuario,
                    ENT_QUOTES,
                    'UTF-8'
                ); ?>

            </span>


            <a
                href="/?url=login/logout"
                class="btn btn-rosa"
            >

                <i class="fa-solid fa-right-from-bracket"></i>

                Cerrar sesión

            </a>

        </div>

    <?php endif; ?>

</header>


<nav class="menu-admin">

    <div class="menu-titulo">

        <i class="fa-solid fa-user-shield"></i>

        <span>
            Panel de administrador
        </span>

    </div>


    <div class="menu-links">


        <a
            href="/?url=admin/dashboard"
            class="menu-admin-activo"
        >

            <i class="fa-solid fa-house"></i>

            <span>
                Inicio
            </span>

        </a>


        <a href="/?url=admin/periodos">

            <i class="fa-solid fa-calendar-days"></i>

            <span>
                Periodos
            </span>

        </a>


        <!-- PREGUNTAS -->

        <a href="/?url=pregunta">

            <i class="fa-solid fa-list-check"></i>

            <span>
                Preguntas
            </span>

        </a>


        <a href="/?url=admin/escuela">

            <i class="fa-solid fa-school"></i>

            <span>
                Escuelas
            </span>

        </a>


        <a href="/?url=usuario">

            <i class="fa-solid fa-users"></i>

            <span>
                Usuarios
            </span>

        </a>



        <a href="/?url=admin/informes">

            <i class="fa-solid fa-file-lines"></i>

            <span>
                Informes
            </span>

        </a>

        <!-- MATERIALES -->
         <a href="/?url=admin/materiales">

    <i class="fa-solid fa-folder-open"></i>

    <span>
        Materiales
    </span>

</a>

    </div>

</nav>


<main class="admin-contenido">


    <div class="admin-bienvenida">

        <div>

            <span class="admin-etiqueta">

                <i class="fa-solid fa-chart-line"></i>

                Administración

            </span>


            <h1>

                Panel de administrador

            </h1>


            <p>

                Bienvenido al sistema de Plan de Mejora Continua.

                Desde aquí puedes administrar periodos,
                preguntas, escuelas, usuarios e informes.

            </p>

        </div>

    </div>


    <div class="admin-estadisticas">


        <div class="admin-card estadistica-lila">

            <div class="admin-card-icon">

                <i class="fa-solid fa-school"></i>

            </div>


            <div>

                <span>
                    Escuelas
                </span>

                <strong>
                    <?= (int) ($estadisticas['escuelas'] ?? 0); ?>
                </strong>

            </div>

        </div>


        <div class="admin-card estadistica-rosa">

            <div class="admin-card-icon">

                <i class="fa-solid fa-file-lines"></i>

            </div>


            <div>

                <span>
                    Informes
                </span>

                <strong>
                    <?= (int) ($estadisticas['informes'] ?? 0); ?>
                </strong>

            </div>

        </div>



        <div class="admin-card estadistica-morado">

            <div class="admin-card-icon">

                <i class="fa-solid fa-list-check"></i>

            </div>


            <div>

                <span>
                    Preguntas
                </span>

                <strong>
                    <?= (int) ($estadisticas['preguntas'] ?? 0); ?>
                </strong>

            </div>

        </div>



        <div class="admin-card estadistica-malva">

            <div class="admin-card-icon">

                <i class="fa-solid fa-comment-dots"></i>

            </div>


            <div>

                <span>
                    Observaciones
                </span>

                <strong>
                    <?= (int) ($estadisticas['observaciones'] ?? 0); ?>
                </strong>

            </div>

        </div>


    </div>


    <section class="admin-panel">

        <div class="admin-panel-header">

            <div>

                <h2>
                    Administración del sistema
                </h2>

                <p>
                    Selecciona una sección para comenzar.
                </p>

            </div>

        </div>



        <div class="admin-accesos">


            <a
                href="/?url=admin/periodos"
                class="admin-acceso"
            >

                <div class="admin-acceso-icon lila">

                    <i class="fa-solid fa-calendar-days"></i>

                </div>


                <div>

                    <h3>
                        Periodos
                    </h3>

                    <p>
                        Crear y administrar los periodos.
                    </p>

                </div>


                <i class="fa-solid fa-chevron-right"></i>

            </a>


            <a
                href="/?url=pregunta"
                class="admin-acceso"
            >

                <div class="admin-acceso-icon rosa">

                    <i class="fa-solid fa-list-check"></i>

                </div>


                <div>

                    <h3>
                        Preguntas
                    </h3>

                    <p>
                        Crear y administrar las preguntas.
                    </p>

                </div>


                <i class="fa-solid fa-chevron-right"></i>

            </a>


            <a
                href="/?url=admin/escuela"
                class="admin-acceso"
            >

                <div class="admin-acceso-icon morado">

                    <i class="fa-solid fa-school"></i>

                </div>


                <div>

                    <h3>
                        Escuelas
                    </h3>

                    <p>
                        Registrar y administrar escuelas.
                    </p>

                </div>


                <i class="fa-solid fa-chevron-right"></i>

            </a>



            <a
                href="/?url=usuario"
                class="admin-acceso"
            >

                <div class="admin-acceso-icon malva">

                    <i class="fa-solid fa-users"></i>

                </div>


                <div>

                    <h3>
                        Usuarios
                    </h3>

                    <p>
                        Administrar usuarios del sistema.
                    </p>

                </div>


                <i class="fa-solid fa-chevron-right"></i>

            </a>



            <a
                href="/?url=admin/informes"
                class="admin-acceso"
            >

                <div class="admin-acceso-icon verde">

                    <i class="fa-solid fa-file-lines"></i>

                </div>


                <div>

                    <h3>
                        Informes
                    </h3>

                    <p>
                        Consultar y revisar el historial de informes.
                    </p>

                </div>


                <i class="fa-solid fa-chevron-right"></i>

            </a>

              <a
    href="/?url=admin/materiales"
    class="admin-acceso"
>

    <div class="admin-acceso-icon malva">

        <i class="fa-solid fa-folder-open"></i>

    </div>


    <div>

        <h3>
            Materiales
        </h3>

        <p>
            Administrar materiales y recursos.
        </p>

    </div>


    <i class="fa-solid fa-chevron-right"></i>

</a>


        </div>

    </section>


</main>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>