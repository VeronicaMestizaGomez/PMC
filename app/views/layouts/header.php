<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuario = $_SESSION['usuario'] ?? null;

$rol = $_SESSION['rol'] ?? null;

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
        Plan de Mejora Continua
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
        href="/public/css/styles.css?v=<?= time() ?>"
    >


    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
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

                <i class="fa-solid fa-user"></i>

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
                Cerrar sesión
            </a>

        </div>

    <?php endif; ?>

</header>


<?php if ($rol === 'escuela'): ?>

    <nav class="menu-escuela">

        <div class="menu-titulo">

            <i class="fa-solid fa-school"></i>

            <span>
                Panel de escuela
            </span>

        </div>


        <div class="menu-links">

            <a href="/?url=escuela/dashboard">

                <i class="fa-solid fa-house"></i>

                Inicio

            </a>


            <a href="/?url=escuela/actualizar">

                <i class="fa-solid fa-pen-to-square"></i>

                Actualizar datos

            </a>


            <a href="/?url=plan">

                <i class="fa-solid fa-list-check"></i>

                Plan de mejora

            </a>


            <a href="/?url=informe/historial">

                <i class="fa-solid fa-clock-rotate-left"></i>

                Historial

            </a>

        </div>

    </nav>


<?php endif; ?>



<main class="container-fluid">