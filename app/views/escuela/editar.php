<?php

/** @var array $datos */

require __DIR__ . "/../layouts/header.php";

?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h2>

                Actualizar información

            </h2>

            <form

                method="POST"

                action="?url=perfil/guardar">

                <div class="mb-3">

                    <label>Plantel</label>

                    <input

                        type="text"

                        class="form-control"

                        name="nombre"

                        value="<?= $datos["nombre"] ?>"

                        required>

                </div>

                <div class="mb-3">

                    <label>Entidad</label>

                    <input

                        type="text"

                        class="form-control"

                        name="entidad"

                        value="<?= $datos["entidad"] ?>"

                        required>

                </div>

                <div class="mb-3">

                    <label>Director</label>

                    <input

                        type="text"

                        class="form-control"

                        name="director"

                        value="<?= $datos["director"] ?>"

                        required>

                </div>

                <div class="mb-3">

                    <label>Subdirector</label>

                    <input

                        type="text"

                        class="form-control"

                        name="subdirector"

                        value="<?= $datos["subdirector"] ?>">

                </div>

                <div class="mb-3">

                    <label>Correo</label>

                    <input

                        type="email"

                        class="form-control"

                        name="correo"

                        value="<?= $datos["correo"] ?>">

                </div>

                <div class="mb-3">

                    <label>Teléfono</label>

                    <input

                        type="text"

                        class="form-control"

                        name="telefono"

                        value="<?= $datos["telefono"] ?>">

                </div>

                <div class="mb-3">

                    <label>Dirección</label>

                    <textarea

                        class="form-control"

                        rows="4"

                        name="direccion"><?= $datos["direccion"] ?></textarea>

                </div>

                <button

                    class="btn btn-success">

                    Guardar cambios

                </button>

                <a

                    href="?url=escuela/dashboard"

                    class="btn btn-secondary">

                    Cancelar

                </a>

            </form>

        </div>

    </div>

</div>

<?php require __DIR__ . "/../layouts/footer.php"; ?> 