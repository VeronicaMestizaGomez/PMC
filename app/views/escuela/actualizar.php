<?php

use app\core\Security;

$escuela = $escuela ?? [];
$directivos = $directivos ?? [];

$cct = $escuela['cct'] ?? '';
$nombre = $escuela['nombre'] ?? '';
$entidad = $escuela['entidad'] ?? '';
$municipio = $escuela['municipio'] ?? '';
$nivel = $escuela['nivel'] ?? '';
$telefono = $escuela['telefono'] ?? '';
$correo = $escuela['correo'] ?? '';
$direccion = $escuela['direccion'] ?? '';

$director = $directivos['director'] ?? '';
$subdirector = $directivos['subdirector'] ?? '';
?>

<div class="actualizar-container">

    <div class="actualizar-card">

        <div class="actualizar-header">

            <div class="actualizar-icon">

                <i class="fa-solid fa-school"></i>

            </div>

            <h2>
                Actualizar datos de la escuela
            </h2>

            <p>
                Mantén actualizada la información institucional
                de tu escuela.
            </p>

        </div>


        <?php if (!empty($success)): ?>

            <div class="alerta alerta-success">

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    <?= Security::e($success) ?>
                </span>

            </div>

        <?php endif; ?>


        <?php if (!empty($error)): ?>

            <div class="alerta alerta-error">

                <i class="fa-solid fa-circle-exclamation"></i>

                <span>
                    <?= Security::e($error) ?>
                </span>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            action="?url=escuela/guardarActualizacion"
            class="actualizar-form"
        >

            <?= Security::csrfField() ?>


            <div class="form-section">

                <div class="form-section-title">

                    <i class="fa-solid fa-building"></i>

                    <h4>
                        Datos generales
                    </h4>

                </div>


                <div class="form-grid">


                    <div class="input-group-custom">

                        <label for="cct">
                            CCT
                        </label>

                        <input
                            type="text"
                            id="cct"
                            name="cct"
                            value="<?= Security::e($cct ?? '') ?>"
                            readonly
                        >

                        <small>
                            El CCT no puede modificarse.
                        </small>

                    </div>


                    <div class="input-group-custom">

                        <label for="nombre">
                            Nombre de la escuela
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="<?= Security::e($nombre ?? '') ?>"
                            required
                        >

                    </div>


                    <div class="input-group-custom">

                        <label for="entidad">
                            Entidad
                        </label>

                        <input
                            type="text"
                            id="entidad"
                            name="entidad"
                            value="<?= Security::e($entidad ?? '') ?>"
                        >

                    </div>


                    <div class="input-group-custom">

                        <label for="municipio">
                            Municipio
                        </label>

                        <input
                            type="text"
                            id="municipio"
                            name="municipio"
                            value="<?= Security::e($municipio ?? '') ?>"
                        >

                    </div>

                    <div class="input-group-custom">

                        <label for="nivel">
                            Nivel educativo
                        </label>

                        <input
                            type="text"
                            id="nivel"
                            name="nivel"
                            value="<?= Security::e($nivel ?? '') ?>"
                        >

                    </div>


                    <div class="input-group-custom">

                        <label for="telefono">
                            Teléfono
                        </label>

                        <input
                            type="text"
                            id="telefono"
                            name="telefono"
                            value="<?= Security::e($telefono ?? '') ?>"
                        >

                    </div>


                    <div class="input-group-custom">

                        <label for="correo">
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            id="correo"
                            name="correo"
                            value="<?= Security::e($correo ?? '') ?>"
                        >

                    </div>


                </div>


                <div class="input-group-custom">

                    <label for="direccion">
                        Dirección
                    </label>

                    <textarea
                        id="direccion"
                        name="direccion"
                        rows="4"
                    ><?= Security::e($direccion ?? '') ?></textarea>

                </div>

            </div>


            <div class="form-section">

                <div class="form-section-title">

                    <i class="fa-solid fa-user-tie"></i>

                    <h4>
                        Directivos
                    </h4>

                </div>


                <div class="form-grid">


                    <div class="input-group-custom">

                        <label for="director">

                            <i class="fa-solid fa-user"></i>

                            Director(a)

                        </label>

                        <input
                            type="text"
                            id="director"
                            name="director"
                            value="<?= Security::e($director ?? '') ?>"
                            placeholder="Nombre completo del director"
                        >

                    </div>


                    <div class="input-group-custom">

                        <label for="subdirector">

                            <i class="fa-solid fa-user"></i>

                            Subdirector(a)

                        </label>

                        <input
                            type="text"
                            id="subdirector"
                            name="subdirector"
                            value="<?= Security::e($subdirector ?? '') ?>"
                            placeholder="Nombre completo del subdirector"
                        >

                    </div>

                </div>

            </div>


            <div class="actualizar-actions">

                <a
                    href="?url=escuela/dashboard"
                    class="btn-cancelar"
                >

                    <i class="fa-solid fa-arrow-left"></i>

                    Regresar

                </a>


                <button
                    type="submit"
                    class="btn-guardar"
                >

                    <i class="fa-solid fa-floppy-disk"></i>

                    Guardar cambios

                </button>

            </div>

        </form>

    </div>

</div>


<?php if (!empty($success)): ?>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const alerta = document.querySelector('.alerta-success');

    if (!alerta) {
        return;
    }

    setTimeout(function () {

        alerta.style.opacity = '0';

        alerta.style.transform = 'translateY(-10px)';

        setTimeout(function () {

            alerta.remove();

        }, 300);

    }, 3500);

});

</script>

<?php endif; ?>