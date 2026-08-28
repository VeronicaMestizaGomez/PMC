<?php

declare(strict_types=1);

if (
    session_status() === PHP_SESSION_NONE
) {
    session_start();
}

$usuario =
    $_SESSION['usuario'] ?? null;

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
        Materiales | Plan de Mejora Continua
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
                    (string)$usuario,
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

        <a href="/?url=admin/dashboard">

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


        <a
            href="/?url=admin/materiales"
            class="menu-admin-activo"
        >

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

                <i class="fa-solid fa-folder-open"></i>

                Recursos del sistema

            </span>


            <h1>
                Materiales
            </h1>


            <p>
                Administra lineamientos, guías y esquemas
                disponibles para las escuelas.
            </p>

        </div>

    </div>


    <?php if (!empty($mensaje)): ?>

        <div class="alert alert-success">

            <i class="fa-solid fa-circle-check"></i>

            <?= htmlspecialchars(
                $mensaje,
                ENT_QUOTES,
                'UTF-8'
            ); ?>

        </div>

    <?php endif; ?>


    <?php if (!empty($error)): ?>

        <div class="alert alert-danger">

            <i class="fa-solid fa-triangle-exclamation"></i>

            <?= htmlspecialchars(
                $error,
                ENT_QUOTES,
                'UTF-8'
            ); ?>

        </div>

    <?php endif; ?>



    <section class="admin-panel">

        <div class="admin-panel-header">

            <div>

                <h2>
                    Agregar material
                </h2>

                <p>
                    Sube un PDF o una imagen desde tu computadora.
                </p>

            </div>

        </div>


        <form
            action="/?url=admin/materiales/guardar"
            method="POST"
            enctype="multipart/form-data"
            class="material-form"
        >


            <div class="row g-4">



                <div class="col-md-6">

                    <label
                        for="tipo"
                        class="form-label"
                    >
                        Tipo de material
                    </label>


                    <select
                        name="tipo"
                        id="tipo"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Selecciona un tipo
                        </option>

                        <option value="LINEAMIENTO">
                            Lineamiento
                        </option>

                        <option value="GUIA">
                            Guía
                        </option>

                        <option value="ESQUEMA">
                            Esquema
                        </option>

                    </select>

                </div>


                <div class="col-md-6">

                    <label
                        for="anio"
                        class="form-label"
                    >
                        Año
                    </label>


                    <input
                        type="number"
                        name="anio"
                        id="anio"
                        class="form-control"
                        min="2000"
                        max="2100"
                        placeholder="Ej. 2026"
                    >

                </div>


                <div class="col-12">

                    <label
                        for="titulo"
                        class="form-label"
                    >
                        Título
                    </label>


                    <input
                        type="text"
                        name="titulo"
                        id="titulo"
                        class="form-control"
                        maxlength="255"
                        required
                    >

                </div>


                <div class="col-12">

                    <label
                        for="descripcion"
                        class="form-label"
                    >
                        Descripción
                    </label>


                    <textarea
                        name="descripcion"
                        id="descripcion"
                        class="form-control"
                        rows="4"
                        placeholder="Descripción breve del material..."
                    ></textarea>

                </div>


                <div class="col-12">

                    <label
                        for="archivo"
                        class="form-label"
                    >
                        Archivo
                    </label>


                    <input
                        type="file"
                        name="archivo"
                        id="archivo"
                        class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                        required
                    >


                    <div class="form-text">

                        <i class="fa-solid fa-shield-halved"></i>

                        Formatos permitidos:
                        PDF, JPG, JPEG y PNG.

                        Tamaño máximo:
                        10 MB.

                    </div>

                </div>


                <div class="col-12">

                    <button
                        type="submit"
                        class="btn btn-rosa"
                    >

                        <i class="fa-solid fa-cloud-arrow-up"></i>

                        Cargar material

                    </button>

                </div>

            </div>

        </form>

    </section>


    <section class="admin-panel mt-4">

        <div class="admin-panel-header">

            <div>

                <h2>
                    Materiales registrados
                </h2>

                <p>
                    Recursos disponibles en el sistema.
                </p>

            </div>

        </div>


        <?php if (empty($materiales)): ?>

            <div class="material-vacio">

                <i class="fa-solid fa-folder-open"></i>

                <h3>
                    No hay materiales
                </h3>

                <p>
                    Todavía no se han cargado materiales.
                </p>

            </div>

        <?php else: ?>

            <div class="materiales-grid">


                <?php foreach ($materiales as $material): ?>

                    <article class="material-card">


                        <div class="material-card-icon">

                            <?php if (
                                !empty($material['archivo'])
                            ): ?>

                                <?php
                                $extension = strtolower(
                                    pathinfo(
                                        (string)$material['archivo'],
                                        PATHINFO_EXTENSION
                                    )
                                );
                                ?>


                                <?php if ($extension === 'pdf'): ?>

                                    <i class="fa-solid fa-file-pdf"></i>

                                <?php else: ?>

                                    <i class="fa-solid fa-file-image"></i>

                                <?php endif; ?>

                            <?php else: ?>

                                <i class="fa-solid fa-file"></i>

                            <?php endif; ?>

                        </div>


                        <div class="material-card-body">


                            <span class="material-tipo">

                                <?= htmlspecialchars(
                                    (string)$material['tipo'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>

                            </span>


                            <h3>

                                <?= htmlspecialchars(
                                    (string)$material['titulo'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ); ?>

                            </h3>


                            <?php if (
                                !empty($material['descripcion'])
                            ): ?>

                                <p>

                                    <?= htmlspecialchars(
                                        (string)$material['descripcion'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>

                                </p>

                            <?php endif; ?>


                            <?php if (
                                !empty($material['anio'])
                            ): ?>

                                <small>

                                    <i class="fa-regular fa-calendar"></i>

                                    <?= (int)$material['anio']; ?>

                                </small>

                            <?php endif; ?>

                        </div>


                        <div class="material-card-footer">


                            <?php if (
                                !empty($material['archivo'])
                            ): ?>

                                <span class="material-estado">

                                    <?php if (
                                        (int)$material['activo'] === 1
                                    ): ?>

                                        <i class="fa-solid fa-circle-check"></i>

                                        Activo

                                    <?php else: ?>

                                        <i class="fa-solid fa-circle-xmark"></i>

                                        Inactivo

                                    <?php endif; ?>

                                </span>


                                <a
                                    href="/?url=admin/materiales/descargar&id=<?= (int)$material['id']; ?>"
                                    class="btn btn-sm btn-rosa"
                                >

                                    <i class="fa-solid fa-download"></i>

                                    Descargar

                                </a>

                            <?php endif; ?>


                            <form
                                action="/?url=admin/materiales/cambiarEstado"
                                method="POST"
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int)$material['id']; ?>"
                                >


                                <button
                                    type="submit"
                                    class="btn btn-sm btn-outline-secondary"
                                >

                                    <?php if (
                                        (int)$material['activo'] === 1
                                    ): ?>

                                        <i class="fa-solid fa-toggle-off"></i>

                                        Desactivar

                                    <?php else: ?>

                                        <i class="fa-solid fa-toggle-on"></i>

                                        Activar

                                    <?php endif; ?>

                                </button>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>


            </div>

        <?php endif; ?>

    </section>


</main>



<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


</body>

</html>