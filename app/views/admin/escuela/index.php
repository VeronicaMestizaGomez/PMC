<?php

declare(strict_types=1);

use app\core\Security;


/*
|--------------------------------------------------------------------------
| VARIABLES
|--------------------------------------------------------------------------
*/

$escuelas =
    $escuelas
    ?? [];


$usuario =
    $usuario
    ?? ($_SESSION['usuario'] ?? null);


$success =
    $_SESSION['success']
    ?? null;


$error =
    $_SESSION['error']
    ?? null;


$credenciales =
    $_SESSION['credenciales_escuela']
    ?? null;


unset(
    $_SESSION['success'],
    $_SESSION['error'],
    $_SESSION['credenciales_escuela']
);

?>


<!-- =========================================================
     MENÚ ADMINISTRADOR
     ========================================================= -->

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


        <a
            href="/?url=admin/escuela"
            class="menu-admin-activo"
        >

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

    </div>

</nav>


<!-- =========================================================
     CONTENIDO PRINCIPAL
     ========================================================= -->

<main class="admin-contenido">


    <!-- =====================================================
         ENCABEZADO
         ===================================================== -->

    <div class="admin-bienvenida">

        <div>

            <span class="admin-etiqueta">

                <i class="fa-solid fa-school"></i>

                Gestión de escuelas

            </span>


            <h1>
                Escuelas
            </h1>


            <p>
                Administración y gestión de las escuelas
                registradas en el sistema.
            </p>

        </div>


        <div>

            <button
                type="button"
                class="btn btn-primary btn-lg btn-rosa"
                data-bs-toggle="modal"
                data-bs-target="#modalNuevaEscuela"
            >

                <i class="fa-solid fa-school-circle-plus me-2"></i>

                Nueva escuela

            </button>

        </div>

    </div>


    <!-- =====================================================
         MENSAJE DE ÉXITO
         ===================================================== -->

    <?php if ($success): ?>

        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >

            <i class="fa-solid fa-circle-check me-2"></i>

            <?= Security::e(
                (string) $success
            ) ?>


            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"
            ></button>

        </div>

    <?php endif; ?>


    <!-- =====================================================
         MENSAJE DE ERROR
         ===================================================== -->

    <?php if ($error): ?>

        <div
            class="alert alert-danger alert-dismissible fade show"
            role="alert"
        >

            <i
                class="fa-solid fa-triangle-exclamation me-2"
            ></i>

            <?= Security::e(
                (string) $error
            ) ?>


            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Cerrar"
            ></button>

        </div>

    <?php endif; ?>


    <!-- =====================================================
         CREDENCIALES GENERADAS
         ===================================================== -->

    <?php if ($credenciales): ?>

        <div class="alert alert-info">

            <h5 class="alert-heading">

                <i class="fa-solid fa-key me-2"></i>

                Credenciales de acceso de la escuela

            </h5>


            <hr>


            <p class="mb-2">

                <strong>
                    Escuela:
                </strong>

                <?= Security::e(
                    (string) (
                        $credenciales['escuela']
                        ?? ''
                    )
                ) ?>

            </p>


            <p class="mb-2">

                <strong>
                    CCT:
                </strong>

                <?= Security::e(
                    (string) (
                        $credenciales['cct']
                        ?? ''
                    )
                ) ?>

            </p>


            <p class="mb-2">

                <strong>
                    Usuario:
                </strong>

                <code>
                    <?= Security::e(
                        (string) (
                            $credenciales['usuario']
                            ?? ''
                        )
                    ) ?>
                </code>

            </p>


            <p class="mb-0">

                <strong>
                    Contraseña:
                </strong>

                <code>
                    <?= Security::e(
                        (string) (
                            $credenciales['password']
                            ?? ''
                        )
                    ) ?>
                </code>

            </p>

        </div>

    <?php endif; ?>


    <!-- =====================================================
         PANEL PRINCIPAL
         ===================================================== -->

    <section class="admin-panel escuela-panel">


        <!-- =================================================
             CABECERA DEL PANEL
             ================================================= -->

        <div class="admin-panel-header">

            <div>

                <h2>

                    <i class="fa-solid fa-school"></i>

                    Escuelas registradas

                </h2>

                <p>

                    Consulta, administra y actualiza
                    las escuelas del sistema.

                </p>

            </div>


            <div class="total-escuelas">

                <span>
                    Total
                </span>

                <strong>
                    <?= count($escuelas) ?>
                </strong>

            </div>

        </div>


        <!-- =================================================
             CONTENIDO DEL PANEL
             ================================================= -->

        <div class="admin-panel-body">


            <?php if (empty($escuelas)): ?>


                <!-- =========================================
                     ESTADO VACÍO
                     ========================================= -->

                <div class="escuelas-vacio">

                    <div class="escuelas-vacio-icono">

                        <i class="fa-solid fa-school"></i>

                    </div>


                    <h3>
                        No hay escuelas registradas
                    </h3>


                    <p>

                        Registra la primera escuela
                        para comenzar a administrar
                        la información.

                    </p>


                    <button
                        type="button"
                        class="btn btn-primary btn-rosa"
                        data-bs-toggle="modal"
                        data-bs-target="#modalNuevaEscuela"
                    >

                        <i class="fa-solid fa-plus me-2"></i>

                        Registrar primera escuela

                    </button>

                </div>


            <?php else: ?>


                <!-- =========================================
                     TABLA
                     ========================================= -->

                <div class="table-responsive">

                    <table
                        class="table table-hover align-middle"
                    >

                        <thead>

                            <tr>

                                <th>
                                    CCT
                                </th>

                                <th>
                                    Escuela
                                </th>

                                <th>
                                    Entidad
                                </th>

                                <th>
                                    Municipio
                                </th>

                                <th>
                                    Nivel
                                </th>

                                <th>
                                    Director(a)
                                </th>

                                <th class="text-center">
                                    Estado
                                </th>

                                <th class="text-center">
                                    Diagnóstico
                                </th>

                                <th class="text-center">
                                    Acciones
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php foreach (
                                $escuelas
                                as $escuela
                            ): ?>


                                <?php

                                $escuelaId =
                                    (int) (
                                        $escuela['id']
                                        ?? 0
                                    );


                                $cct =
                                    (string) (
                                        $escuela['cct']
                                        ?? ''
                                    );


                                $nombre =
                                    (string) (
                                        $escuela['nombre']
                                        ?? ''
                                    );


                                $entidad =
                                    (string) (
                                        $escuela['entidad']
                                        ?? ''
                                    );


                                $municipio =
                                    (string) (
                                        $escuela['municipio']
                                        ?? ''
                                    );


                                $nivel =
                                    (string) (
                                        $escuela['nivel']
                                        ?? ''
                                    );


                                $director =
                                    (string) (
                                        $escuela['director']
                                        ?? ''
                                    );


                                $estado =
                                    strtoupper(
                                        trim(
                                            (string) (
                                                $escuela['estado']
                                                ?? 'ACTIVA'
                                            )
                                        )
                                    );


                                $diagnostico =
                                    (bool) (
                                        $escuela[
                                            'diagnostico_completado'
                                        ]
                                        ?? false
                                    );

                                ?>


                                <tr>


                                    <!-- CCT -->

                                    <td>

                                        <span class="cct-badge">

                                            <?= Security::e(
                                                $cct
                                            ) ?>

                                        </span>

                                    </td>


                                    <!-- ESCUELA -->

                                    <td>

                                        <div class="escuela-nombre">

                                            <i
                                                class="fa-solid fa-building-columns"
                                            ></i>

                                            <strong>

                                                <?= Security::e(
                                                    $nombre
                                                ) ?>

                                            </strong>

                                        </div>

                                    </td>


                                    <!-- ENTIDAD -->

                                    <td>

                                        <?= Security::e(
                                            $entidad
                                        ) ?>

                                    </td>


                                    <!-- MUNICIPIO -->

                                    <td>

                                        <?= Security::e(
                                            $municipio
                                        ) ?>

                                    </td>


                                    <!-- NIVEL -->

                                    <td>

                                        <?php if (
                                            $nivel !== ''
                                        ): ?>

                                            <span class="nivel-badge">

                                                <?= Security::e(
                                                    $nivel
                                                ) ?>

                                            </span>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                No especificado
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- DIRECTOR -->

                                    <td>

                                        <?php if (
                                            $director !== ''
                                        ): ?>

                                            <div class="director-info">

                                                <i
                                                    class="fa-solid fa-user-tie"
                                                ></i>

                                                <span>

                                                    <?= Security::e(
                                                        $director
                                                    ) ?>

                                                </span>

                                            </div>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                Sin registrar
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- ESTADO -->

                                    <td class="text-center">

                                        <?php if (
                                            $estado === 'ACTIVA'
                                        ): ?>

                                            <span
                                                class="badge bg-success"
                                            >

                                                <i
                                                    class="fa-solid fa-circle-check me-1"
                                                ></i>

                                                Activa

                                            </span>

                                        <?php else: ?>

                                            <span
                                                class="badge bg-secondary"
                                            >

                                                <i
                                                    class="fa-solid fa-circle-minus me-1"
                                                ></i>

                                                Inactiva

                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- DIAGNÓSTICO -->

                                    <td class="text-center">

                                        <?php if (
                                            $diagnostico
                                        ): ?>

                                            <span
                                                class="badge bg-success"
                                            >

                                                <i
                                                    class="fa-solid fa-check me-1"
                                                ></i>

                                                Completado

                                            </span>

                                        <?php else: ?>

                                            <span
                                                class="badge bg-warning text-dark"
                                            >

                                                <i
                                                    class="fa-solid fa-clock me-1"
                                                ></i>

                                                Pendiente

                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- ACCIONES -->

                                    <td class="text-center">

                                        <div
                                            class="acciones-escuela"
                                        >


                                            <!-- EDITAR -->

                                            <a
                                                href="?url=admin/escuela/editar&id=<?= $escuelaId ?>"
                                                class="btn btn-sm btn-outline-primary"
                                                title="Editar escuela"
                                            >

                                                <i
                                                    class="fa-solid fa-pen-to-square"
                                                ></i>

                                            </a>


                                            <!-- ESTADO -->

                                            <?php if (
                                                $estado === 'ACTIVA'
                                            ): ?>

                                                <form
                                                    method="POST"
                                                    action="?url=admin/escuela/cambiarEstado"
                                                    class="d-inline"
                                                    onsubmit="return confirm('¿Deseas desactivar esta escuela?');"
                                                >

                                                    <?= Security::csrfField() ?>


                                                    <input
                                                        type="hidden"
                                                        name="id"
                                                        value="<?= $escuelaId ?>"
                                                    >


                                                    <input
                                                        type="hidden"
                                                        name="estado"
                                                        value="INACTIVA"
                                                    >


                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-warning"
                                                        title="Desactivar escuela"
                                                    >

                                                        <i
                                                            class="fa-solid fa-pause"
                                                        ></i>

                                                    </button>

                                                </form>


                                            <?php else: ?>


                                                <form
                                                    method="POST"
                                                    action="?url=admin/escuela/cambiarEstado"
                                                    class="d-inline"
                                                    onsubmit="return confirm('¿Deseas activar esta escuela?');"
                                                >

                                                    <?= Security::csrfField() ?>


                                                    <input
                                                        type="hidden"
                                                        name="id"
                                                        value="<?= $escuelaId ?>"
                                                    >


                                                    <input
                                                        type="hidden"
                                                        name="estado"
                                                        value="ACTIVA"
                                                    >


                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-success"
                                                        title="Activar escuela"
                                                    >

                                                        <i
                                                            class="fa-solid fa-play"
                                                        ></i>

                                                    </button>

                                                </form>

                                            <?php endif; ?>

                                        </div>

                                    </td>

                                </tr>


                            <?php endforeach; ?>


                        </tbody>

                    </table>

                </div>


            <?php endif; ?>


        </div>

    </section>


</main>


<!-- =========================================================
     MODAL NUEVA ESCUELA
     ========================================================= -->

<div
    class="modal fade"
    id="modalNuevaEscuela"
    tabindex="-1"
    aria-labelledby="modalNuevaEscuelaLabel"
    aria-hidden="true"
>


    <div
        class="modal-dialog modal-lg modal-dialog-centered"
    >


        <div class="modal-content">


            <form
                method="POST"
                action="?url=admin/escuela/guardar"
            >


                <!-- =============================================
                     HEADER MODAL
                     ============================================= -->

                <div class="modal-header">


                    <h5
                        class="modal-title"
                        id="modalNuevaEscuelaLabel"
                    >

                        <i
                            class="fa-solid fa-school-circle-plus me-2"
                        ></i>

                        Registrar escuela

                    </h5>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar"
                    ></button>


                </div>


                <!-- =============================================
                     BODY MODAL
                     ============================================= -->

                <div class="modal-body">


                    <?= Security::csrfField() ?>


                    <!-- DATOS ESCUELA -->

                    <h6>
                        Datos de la escuela
                    </h6>


                    <div class="row g-3">


                        <!-- NOMBRE -->

                        <div class="col-md-8">

                            <label
                                for="nombre"
                                class="form-label"
                            >

                                Nombre de la escuela

                                <span class="text-danger">
                                    *
                                </span>

                            </label>


                            <input
                                type="text"
                                class="form-control"
                                id="nombre"
                                name="nombre"
                                maxlength="250"
                                required
                            >

                        </div>


                        <!-- CCT -->

                        <div class="col-md-4">

                            <label
                                for="cct"
                                class="form-label"
                            >

                                CCT

                                <span class="text-danger">
                                    *
                                </span>

                            </label>


                            <input
                                type="text"
                                class="form-control text-uppercase"
                                id="cct"
                                name="cct"
                                maxlength="20"
                                required
                            >

                        </div>


                        <!-- NIVEL -->

                        <div class="col-md-4">

                            <label
                                for="nivel"
                                class="form-label"
                            >

                                Nivel educativo

                            </label>


                            <select
                                class="form-select"
                                id="nivel"
                                name="nivel"
                            >

                                <option value="">
                                    No especificado
                                </option>


                                <option value="MEDIA SUPERIOR">
                                    MEDIA SUPERIOR
                                </option>

                            </select>

                        </div>


                        <!-- TELÉFONO -->

                        <div class="col-md-4">

                            <label
                                for="telefono"
                                class="form-label"
                            >

                                Teléfono

                            </label>


                            <input
                                type="text"
                                class="form-control"
                                id="telefono"
                                name="telefono"
                                maxlength="20"
                            >

                        </div>


                        <!-- CORREO -->

                        <div class="col-md-4">

                            <label
                                for="correo"
                                class="form-label"
                            >

                                Correo electrónico

                            </label>


                            <input
                                type="email"
                                class="form-control"
                                id="correo"
                                name="correo"
                                maxlength="150"
                            >

                        </div>


                        <!-- ENTIDAD -->

                        <div class="col-md-6">

                            <label
                                for="entidad"
                                class="form-label"
                            >

                                Entidad

                            </label>


                            <input
                                type="text"
                                class="form-control"
                                id="entidad"
                                name="entidad"
                                maxlength="100"
                            >

                        </div>


                        <!-- MUNICIPIO -->

                        <div class="col-md-6">

                            <label
                                for="municipio"
                                class="form-label"
                            >

                                Municipio

                            </label>


                            <input
                                type="text"
                                class="form-control"
                                id="municipio"
                                name="municipio"
                                maxlength="100"
                            >

                        </div>


                        <!-- DIRECCIÓN -->

                        <div class="col-12">

                            <label
                                for="direccion"
                                class="form-label"
                            >

                                Dirección

                            </label>


                            <textarea
                                class="form-control"
                                id="direccion"
                                name="direccion"
                                rows="2"
                            ></textarea>

                        </div>


                    </div>


                    <!-- DIRECTIVOS -->

                    <h6 class="mt-4">

                        Datos de los directivos

                    </h6>


                    <div class="row g-3">


                        <!-- DIRECTOR -->

                        <div class="col-md-6">

                            <label
                                for="director"
                                class="form-label"
                            >

                                Director(a)

                            </label>


                            <input
                                type="text"
                                class="form-control"
                                id="director"
                                name="director"
                                maxlength="250"
                            >

                        </div>


                        <!-- SUBDIRECTOR -->

                        <div class="col-md-6">

                            <label
                                for="subdirector"
                                class="form-label"
                            >

                                Subdirector(a)

                            </label>


                            <input
                                type="text"
                                class="form-control"
                                id="subdirector"
                                name="subdirector"
                                maxlength="250"
                            >

                        </div>


                    </div>


                    <!-- ESTADO -->

                    <div class="mt-4">

                        <label
                            for="estado"
                            class="form-label"
                        >

                            Estado

                        </label>


                        <select
                            class="form-select"
                            id="estado"
                            name="estado"
                        >

                            <option
                                value="ACTIVA"
                                selected
                            >
                                ACTIVA
                            </option>


                            <option value="INACTIVA">
                                INACTIVA
                            </option>

                        </select>

                    </div>


                    <!-- INFORMACIÓN -->

                    <div class="alert alert-light mt-4 mb-0">

                        <i
                            class="fa-solid fa-circle-info me-2"
                        ></i>

                        Solo el
                        <strong>CCT</strong>
                        y el
                        <strong>nombre de la escuela</strong>
                        son obligatorios.

                        Los demás datos podrán ser
                        actualizados posteriormente por
                        la escuela.

                    </div>


                </div>


                <!-- =============================================
                     FOOTER MODAL
                     ============================================= -->

                <div class="modal-footer">


                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >

                        Cancelar

                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        <i
                            class="fa-solid fa-floppy-disk me-1"
                        ></i>

                        Registrar escuela

                    </button>


                </div>


            </form>


        </div>

    </div>

</div>