<?php

declare(strict_types=1);

use app\core\Security;


/*
|--------------------------------------------------------------------------
| VARIABLES
|--------------------------------------------------------------------------
*/

$escuela =
    $escuela
    ?? [];

$directivos =
    $directivos
    ?? [];

$escuelaId =
    (int) (
        $escuela['id']
        ?? 0
    );

$nombre =
    (string) (
        $escuela['nombre']
        ?? ''
    );

$cct =
    (string) (
        $escuela['cct']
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

$telefono =
    (string) (
        $escuela['telefono']
        ?? ''
    );

$correo =
    (string) (
        $escuela['correo']
        ?? ''
    );

$direccion =
    (string) (
        $escuela['direccion']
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

$usuario =
    (string) (
        $escuela['usuario']
        ?? ''
    );

$director =
    (string) (
        $directivos['director']
        ?? ''
    );

$subdirector =
    (string) (
        $directivos['subdirector']
        ?? ''
    );

$success =
    $_SESSION['success']
    ?? null;

$error =
    $_SESSION['error']
    ?? null;

unset(
    $_SESSION['success'],
    $_SESSION['error']
);

?>

<div class="container-fluid py-4">

    <!-- ===================================================== -->
    <!-- ENCABEZADO -->
    <!-- ===================================================== -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h1 class="h3 mb-1">

                <i class="fa-solid fa-school me-2"></i>

                Editar escuela

            </h1>

            <p class="text-muted mb-0">

                Actualiza la información general,
                directivos y acceso de la escuela.

            </p>

        </div>

        <a
            href="?url=admin/escuela"
            class="btn btn-outline-secondary"
        >

            <i class="bi bi-arrow-left me-1"></i>

            Regresar

        </a>

    </div>


    <!-- ===================================================== -->
    <!-- MENSAJE ÉXITO -->
    <!-- ===================================================== -->

    <?php if ($success): ?>

        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >

            <i class="bi bi-check-circle me-2"></i>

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


    <!-- ===================================================== -->
    <!-- MENSAJE ERROR -->
    <!-- ===================================================== -->

    <?php if ($error): ?>

        <div
            class="alert alert-danger alert-dismissible fade show"
            role="alert"
        >

            <i class="bi bi-exclamation-triangle me-2"></i>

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


    <!-- ===================================================== -->
    <!-- FORMULARIO PRINCIPAL -->
    <!-- ===================================================== -->

    <div class="card shadow-sm border-0">

        <!-- ================================================= -->
        <!-- CABECERA -->
        <!-- ================================================= -->

        <div class="card-header bg-white py-3">

            <h5 class="mb-0">

                <i
                    class="bi bi-pencil-square me-2"
                ></i>

                Información de la escuela

            </h5>

            <small class="text-muted">

                CCT:
                <?= Security::e($cct) ?>

            </small>

        </div>


        <div class="card-body">

            <form
                method="POST"
                action="?url=admin/escuela/actualizar"
                id="formEditarEscuela"
            >

                <?= Security::csrfField() ?>


                <input
                    type="hidden"
                    name="id"
                    value="<?= $escuelaId ?>"
                >


                <!-- ================================================= -->
                <!-- DATOS ESCUELA -->
                <!-- ================================================= -->

                <h6
                    class="border-bottom pb-2 mb-3"
                >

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
                            value="<?= Security::e(
                                $nombre
                            ) ?>"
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
                            value="<?= Security::e(
                                $cct
                            ) ?>"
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

                            <option
                                value=""
                                <?= $nivel === ''
                                    ? 'selected'
                                    : '' ?>
                            >
                                No especificado
                            </option>

                            <option
                                value="MEDIA SUPERIOR"
                                <?= $nivel === 'MEDIA SUPERIOR'
                                    ? 'selected'
                                    : '' ?>
                            >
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
                            value="<?= Security::e(
                                $telefono
                            ) ?>"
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
                            value="<?= Security::e(
                                $correo
                            ) ?>"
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
                            value="<?= Security::e(
                                $entidad
                            ) ?>"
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
                            value="<?= Security::e(
                                $municipio
                            ) ?>"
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
                            rows="3"
                        ><?= Security::e(
                            $direccion
                        ) ?></textarea>

                    </div>

                </div>


                <!-- ================================================= -->
                <!-- DIRECTIVOS -->
                <!-- ================================================= -->

                <h6
                    class="border-bottom pb-2 mb-3 mt-4"
                >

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
                            value="<?= Security::e(
                                $director
                            ) ?>"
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
                            value="<?= Security::e(
                                $subdirector
                            ) ?>"
                        >

                    </div>

                </div>


                <!-- ================================================= -->
                <!-- ACCESO DE LA ESCUELA -->
                <!-- ================================================= -->

                <h6
                    class="border-bottom pb-2 mb-3 mt-4"
                >

                    Acceso de la escuela

                </h6>


                <div class="row g-3">


                    <!-- USUARIO -->

                    <div class="col-md-6">

                        <label
                            for="usuario"
                            class="form-label"
                        >

                            Usuario

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i
                                    class="fa-solid fa-user"
                                ></i>

                            </span>

                            <input
                                type="text"
                                class="form-control"
                                id="usuario"
                                value="<?= Security::e(
                                    $usuario
                                ) ?>"
                                readonly
                            >

                        </div>

                        <small class="text-muted">

                            El usuario de acceso
                            no puede modificarse desde aquí.

                            El usuario siempre corresponde
                            a la CCT de la escuela.

                        </small>

                    </div>


                    <!-- NUEVA CONTRASEÑA -->

                    <div class="col-md-6">

                        <label
                            for="nueva_password"
                            class="form-label"
                        >

                            Nueva contraseña

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i
                                    class="fa-solid fa-key"
                                ></i>

                            </span>

                            <input
                                type="password"
                                class="form-control"
                                id="nueva_password"
                                name="nueva_password"
                                minlength="8"
                                maxlength="100"
                                autocomplete="new-password"
                                placeholder="Dejar vacío para conservar"
                            >

                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                id="mostrarPassword"
                                title="Mostrar contraseña"
                            >

                                <i
                                    class="fa-solid fa-eye"
                                ></i>

                            </button>

                        </div>

                        <small class="text-muted">

                            Déjala vacía si no deseas cambiar
                            la contraseña actual.

                        </small>

                    </div>


                    <!-- CONFIRMAR CONTRASEÑA -->

                    <div class="col-md-6 offset-md-6">

                        <label
                            for="confirmar_password"
                            class="form-label"
                        >

                            Confirmar nueva contraseña

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i
                                    class="fa-solid fa-lock"
                                ></i>

                            </span>

                            <input
                                type="password"
                                class="form-control"
                                id="confirmar_password"
                                name="confirmar_password"
                                minlength="8"
                                maxlength="100"
                                autocomplete="new-password"
                                placeholder="Repite la nueva contraseña"
                            >

                        </div>

                        <small
                            class="text-muted"
                            id="mensajePassword"
                        >

                            La contraseña debe tener
                            al menos 8 caracteres.

                        </small>

                    </div>

                </div>


                <!-- ================================================= -->
                <!-- ALERTA CONTRASEÑA -->
                <!-- ================================================= -->

                <div
                    id="alertaPassword"
                    class="alert alert-danger alert-dismissible fade mt-3 d-none"
                    role="alert"
                >

                    <i
                        class="bi bi-exclamation-triangle-fill me-2"
                    ></i>

                    <strong>Atención:</strong>

                    <span id="textoAlertaPassword">
                        Las contraseñas no coinciden.
                    </span>

                    <button
                        type="button"
                        class="btn-close"
                        aria-label="Cerrar"
                        id="cerrarAlertaPassword"
                    ></button>

                </div>


                <!-- ================================================= -->
                <!-- AVISO SEGURIDAD -->
                <!-- ================================================= -->

                <div class="alert alert-light mt-4 mb-0">

                    <i
                        class="bi bi-shield-lock me-2"
                    ></i>

                    <strong>Seguridad:</strong>

                    La nueva contraseña se almacenará
                    de forma segura y reemplazará la
                    contraseña anterior únicamente si
                    completas correctamente ambos campos.

                </div>


                <!-- ================================================= -->
                <!-- ESTADO -->
                <!-- ================================================= -->

                <h6
                    class="border-bottom pb-2 mb-3 mt-4"
                >

                    Estado de la escuela

                </h6>


                <div class="row g-3">

                    <div class="col-md-6">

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
                                <?= $estado === 'ACTIVA'
                                    ? 'selected'
                                    : '' ?>
                            >

                                ACTIVA

                            </option>

                            <option
                                value="INACTIVA"
                                <?= $estado === 'INACTIVA'
                                    ? 'selected'
                                    : '' ?>
                            >

                                INACTIVA

                            </option>

                        </select>

                    </div>

                </div>


                <!-- ================================================= -->
                <!-- BOTONES -->
                <!-- ================================================= -->

                <div
                    class="d-flex justify-content-end gap-2 mt-4"
                >

                    <a
                        href="?url=admin/escuela"
                        class="btn btn-secondary"
                    >

                        <i
                            class="bi bi-arrow-left me-1"
                        ></i>

                        Cancelar

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary"
                        id="btnGuardar"
                    >

                        <i
                            class="bi bi-save me-1"
                        ></i>

                        Guardar cambios

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- ========================================================= -->
<!-- VALIDACIÓN DE CONTRASEÑA -->
<!-- ========================================================= -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const formulario =
            document.getElementById(
                'formEditarEscuela'
            );

        const password =
            document.getElementById(
                'nueva_password'
            );

        const confirmar =
            document.getElementById(
                'confirmar_password'
            );

        const boton =
            document.getElementById(
                'mostrarPassword'
            );

        const mensaje =
            document.getElementById(
                'mensajePassword'
            );

        const alerta =
            document.getElementById(
                'alertaPassword'
            );

        const textoAlerta =
            document.getElementById(
                'textoAlertaPassword'
            );

        const cerrarAlerta =
            document.getElementById(
                'cerrarAlertaPassword'
            );


        if (
            !formulario ||
            !password ||
            !confirmar
        ) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | MOSTRAR / OCULTAR CONTRASEÑA
        |--------------------------------------------------------------------------
        */

        if (boton) {

            boton.addEventListener(
                'click',
                function () {

                    const tipo =
                        password.type === 'password'
                            ? 'text'
                            : 'password';

                    password.type = tipo;
                    confirmar.type = tipo;

                    const icono =
                        boton.querySelector('i');

                    if (icono) {

                        icono.classList.toggle(
                            'fa-eye'
                        );

                        icono.classList.toggle(
                            'fa-eye-slash'
                        );
                    }
                }
            );
        }


        /*
        |--------------------------------------------------------------------------
        | MOSTRAR ALERTA
        |--------------------------------------------------------------------------
        */

        function mostrarAlerta(
            mensajeAlerta
        ) {

            if (textoAlerta) {

                textoAlerta.textContent =
                    mensajeAlerta;
            }

            if (alerta) {

                alerta.classList.remove(
                    'd-none'
                );

                alerta.classList.add(
                    'show'
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | OCULTAR ALERTA
        |--------------------------------------------------------------------------
        */

        function ocultarAlerta() {

            if (alerta) {

                alerta.classList.remove(
                    'show'
                );

                alerta.classList.add(
                    'd-none'
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | CERRAR ALERTA
        |--------------------------------------------------------------------------
        */

        if (cerrarAlerta) {

            cerrarAlerta.addEventListener(
                'click',
                function () {

                    ocultarAlerta();

                }
            );
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR CONTRASEÑA
        |--------------------------------------------------------------------------
        */

        function validarPassword() {

            const nueva =
                password.value;

            const confirmacion =
                confirmar.value;


            /*
            |------------------------------------------------------------------
            | AMBOS VACÍOS
            |------------------------------------------------------------------
            */

            if (
                nueva === ''
                &&
                confirmacion === ''
            ) {

                ocultarAlerta();

                password.classList.remove(
                    'is-invalid',
                    'is-valid'
                );

                confirmar.classList.remove(
                    'is-invalid',
                    'is-valid'
                );

                mensaje.textContent =
                    'Deja ambos campos vacíos para conservar la contraseña actual.';

                mensaje.style.color = '';

                return true;
            }


            /*
            |------------------------------------------------------------------
            | FALTA NUEVA CONTRASEÑA
            |------------------------------------------------------------------
            */

            if (nueva === '') {

                mostrarAlerta(
                    'Debes escribir la nueva contraseña.'
                );

                password.classList.add(
                    'is-invalid'
                );

                password.classList.remove(
                    'is-valid'
                );

                return false;
            }


            /*
            |------------------------------------------------------------------
            | MENOS DE 8 CARACTERES
            |------------------------------------------------------------------
            */

            if (nueva.length < 8) {

                mostrarAlerta(
                    'La nueva contraseña debe tener al menos 8 caracteres.'
                );

                password.classList.add(
                    'is-invalid'
                );

                password.classList.remove(
                    'is-valid'
                );

                confirmar.classList.remove(
                    'is-valid'
                );

                mensaje.textContent =
                    'La contraseña debe tener al menos 8 caracteres.';

                mensaje.style.color =
                    '#dc3545';

                return false;
            }


            /*
            |------------------------------------------------------------------
            | FALTA CONFIRMAR
            |------------------------------------------------------------------
            */

            if (confirmacion === '') {

                mostrarAlerta(
                    'Debes confirmar la nueva contraseña.'
                );

                confirmar.classList.add(
                    'is-invalid'
                );

                confirmar.classList.remove(
                    'is-valid'
                );

                mensaje.textContent =
                    'Escribe nuevamente la contraseña para confirmarla.';

                mensaje.style.color =
                    '#dc3545';

                return false;
            }


            /*
            |------------------------------------------------------------------
            | NO COINCIDEN
            |------------------------------------------------------------------
            */

            if (nueva !== confirmacion) {

                mostrarAlerta(
                    'Las contraseñas no coinciden.'
                );

                password.classList.add(
                    'is-invalid'
                );

                confirmar.classList.add(
                    'is-invalid'
                );

                password.classList.remove(
                    'is-valid'
                );

                confirmar.classList.remove(
                    'is-valid'
                );

                mensaje.textContent =
                    'Las contraseñas no coinciden.';

                mensaje.style.color =
                    '#dc3545';

                return false;
            }


            /*
            |------------------------------------------------------------------
            | TODO CORRECTO
            |------------------------------------------------------------------
            */

            ocultarAlerta();

            password.classList.remove(
                'is-invalid'
            );

            confirmar.classList.remove(
                'is-invalid'
            );

            password.classList.add(
                'is-valid'
            );

            confirmar.classList.add(
                'is-valid'
            );

            mensaje.textContent =
                'Las contraseñas coinciden correctamente.';

            mensaje.style.color =
                '#198754';

            return true;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDAR MIENTRAS ESCRIBE
        |--------------------------------------------------------------------------
        */

        password.addEventListener(
            'input',
            validarPassword
        );

        confirmar.addEventListener(
            'input',
            validarPassword
        );


        /*
        |--------------------------------------------------------------------------
        | VALIDAR ANTES DE ENVIAR
        |--------------------------------------------------------------------------
        */

        formulario.addEventListener(
            'submit',
            function (event) {

                if (
                    !validarPassword()
                ) {

                    event.preventDefault();

                    event.stopPropagation();

                    if (
                        password.value === ''
                        ||
                        password.value.length < 8
                    ) {

                        password.focus();

                    } else {

                        confirmar.focus();
                    }
                }

            }
        );

    }
);

</script>