<?php

declare(strict_types=1);

namespace app\controllers;

use app\core\Controller;
use app\core\Middleware;
use app\core\Security;
use app\models\Escuela;
use Throwable;

class AdminEscuelaController extends Controller
{
    private Escuela $escuela;

    public function __construct()
    {
        Middleware::admin();

        $this->escuela = new Escuela();
    }

    public function index(): void
    {
        $escuelas = $this->escuela->obtenerTodas();

        $this->view(
            'admin/escuela/index',
            [
                'escuelas' => $escuelas
            ]
        );
    }

    public function guardar(): void
    {
        if (
            ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
        ) {
            $this->redirect('admin/escuela');
            return;
        }

        if (!Security::verifyCsrfToken()) {

            $_SESSION['error'] =
                'La solicitud no es válida o el token de seguridad ha expirado.';

            $this->redirect('admin/escuela');
            return;
        }

        $nombre = trim(
            (string) (
                $_POST['nombre'] ?? ''
            )
        );

        $cct = strtoupper(
            trim(
                (string) (
                    $_POST['cct'] ?? ''
                )
            )
        );

        $nivel = strtoupper(
            trim(
                (string) (
                    $_POST['nivel'] ?? ''
                )
            )
        );

        $telefono = trim(
            (string) (
                $_POST['telefono'] ?? ''
            )
        );

        $correo = trim(
            (string) (
                $_POST['correo'] ?? ''
            )
        );

        $entidad = trim(
            (string) (
                $_POST['entidad'] ?? ''
            )
        );

        $municipio = trim(
            (string) (
                $_POST['municipio'] ?? ''
            )
        );

        $direccion = trim(
            (string) (
                $_POST['direccion'] ?? ''
            )
        );

        $estado = strtoupper(
            trim(
                (string) (
                    $_POST['estado'] ?? 'ACTIVA'
                )
            )
        );

        $director = trim(
            (string) (
                $_POST['director'] ?? ''
            )
        );

        $subdirector = trim(
            (string) (
                $_POST['subdirector'] ?? ''
            )
        );

        if ($nombre === '') {

            $_SESSION['error'] =
                'El nombre de la escuela es obligatorio.';

            $this->redirect('admin/escuela');
            return;
        }

        if ($cct === '') {

            $_SESSION['error'] =
                'La CCT es obligatoria.';

            $this->redirect('admin/escuela');
            return;
        }

        if (strlen($cct) > 20) {

            $_SESSION['error'] =
                'La CCT no puede tener más de 20 caracteres.';

            $this->redirect('admin/escuela');
            return;
        }

        $escuelaExistente =
            $this->escuela->buscarPorCct($cct);

        if ($escuelaExistente) {

            $_SESSION['error'] =
                'Ya existe una escuela registrada con esa CCT.';

            $this->redirect('admin/escuela');
            return;
        }

        if ($nivel === '') {
            $nivel = 'MEDIA SUPERIOR';
        }

        if (
            $correo !== ''
            &&
            !filter_var(
                $correo,
                FILTER_VALIDATE_EMAIL
            )
        ) {

            $_SESSION['error'] =
                'El correo electrónico no es válido.';

            $this->redirect('admin/escuela');
            return;
        }

        if (
            !in_array(
                $estado,
                [
                    'ACTIVA',
                    'INACTIVA'
                ],
                true
            )
        ) {
            $estado = 'ACTIVA';
        }

        try {

            $resultado =
                $this->escuela->crear(
                    $nombre,
                    $cct,
                    $nivel,
                    $telefono,
                    $correo,
                    $direccion,
                    $estado
                );

            $escuelaId =
                (int) (
                    $resultado['id'] ?? 0
                );

            if ($escuelaId <= 0) {

                throw new \RuntimeException(
                    'No se pudo obtener el ID de la escuela.'
                );
            }

            if (
                $entidad !== ''
                ||
                $municipio !== ''
            ) {

                $escuelaActual =
                    $this->escuela->buscarPorId(
                        $escuelaId
                    );

                if ($escuelaActual) {

                    $this->escuela->actualizar(
                        $escuelaId,
                        $nombre,
                        $entidad,
                        $municipio,
                        $telefono,
                        $correo,
                        $direccion
                    );
                }
            }

            if (
                $director !== ''
                ||
                $subdirector !== ''
            ) {

                $directivosGuardados =
                    $this->escuela->crearDirectivos(
                        $escuelaId,
                        $director,
                        $subdirector
                    );

                if (!$directivosGuardados) {

                    $_SESSION['error'] =
                        'La escuela fue registrada, pero no fue posible guardar los datos de los directivos.';

                    $this->redirect('admin/escuela');
                    return;
                }
            }

            $_SESSION['credenciales_escuela'] = [

                'escuela' =>
                    $nombre,

                'cct' =>
                    $cct,

                'usuario' =>
                    (string) (
                        $resultado['usuario'] ?? ''
                    ),

                'password' =>
                    (string) (
                        $resultado['password'] ?? ''
                    )
            ];

            $_SESSION['success'] =
                'La escuela fue registrada correctamente.';

        } catch (Throwable $e) {

            $_SESSION['error'] =
                'No fue posible registrar la escuela. Verifica los datos e inténtalo nuevamente.';
        }

        $this->redirect('admin/escuela');
    }


    public function editar(): void
    {
        $id = (int) (
            $_GET['id'] ?? 0
        );

        if ($id <= 0) {

            $_SESSION['error'] =
                'La escuela seleccionada no es válida.';

            $this->redirect('admin/escuela');
            return;
        }

        $escuela =
            $this->escuela->buscarPorId($id);

        if (!$escuela) {

            $_SESSION['error'] =
                'No se encontró la escuela seleccionada.';

            $this->redirect('admin/escuela');
            return;
        }

        $directivos =
            $this->escuela->obtenerDirectivos($id);

        if (!$directivos) {

            $directivos = [
                'director' => '',
                'subdirector' => ''
            ];
        }

        $this->view(
            'admin/escuela/editar',
            [
                'escuela' =>
                    $escuela,

                'directivos' =>
                    $directivos
            ]
        );
    }

    public function actualizar(): void
    {
        if (
            ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
        ) {
            $this->redirect('admin/escuela');
            return;
        }

        if (!Security::verifyCsrfToken()) {

            $_SESSION['error'] =
                'La solicitud no es válida o el token de seguridad ha expirado.';

            $this->redirect('admin/escuela');
            return;
        }

        $id = (int) (
            $_POST['id'] ?? 0
        );

        if ($id <= 0) {

            $_SESSION['error'] =
                'La escuela seleccionada no es válida.';

            $this->redirect('admin/escuela');
            return;
        }


        $nombre = trim(
            (string) (
                $_POST['nombre'] ?? ''
            )
        );

        $cct = strtoupper(
            trim(
                (string) (
                    $_POST['cct'] ?? ''
                )
            )
        );

        $nivel = strtoupper(
            trim(
                (string) (
                    $_POST['nivel'] ?? ''
                )
            )
        );

        $telefono = trim(
            (string) (
                $_POST['telefono'] ?? ''
            )
        );

        $correo = trim(
            (string) (
                $_POST['correo'] ?? ''
            )
        );

        $entidad = trim(
            (string) (
                $_POST['entidad'] ?? ''
            )
        );

        $municipio = trim(
            (string) (
                $_POST['municipio'] ?? ''
            )
        );

        $direccion = trim(
            (string) (
                $_POST['direccion'] ?? ''
            )
        );

        $estado = strtoupper(
            trim(
                (string) (
                    $_POST['estado'] ?? 'ACTIVA'
                )
            )
        );

        $director = trim(
            (string) (
                $_POST['director'] ?? ''
            )
        );

        $subdirector = trim(
            (string) (
                $_POST['subdirector'] ?? ''
            )
        );


        $nuevaPassword = (string) (
            $_POST['nueva_password'] ?? ''
        );

        $confirmarPassword = (string) (
            $_POST['confirmar_password'] ?? ''
        );


        $escuela =
            $this->escuela->buscarPorId($id);

        if (!$escuela) {

            $_SESSION['error'] =
                'La escuela seleccionada no existe.';

            $this->redirect('admin/escuela');
            return;
        }


        if ($nombre === '') {

            $_SESSION['error'] =
                'El nombre de la escuela es obligatorio.';

            $this->redirect(
                'admin/escuela/editar&id=' . $id
            );

            return;
        }


        if ($cct === '') {

            $_SESSION['error'] =
                'La CCT es obligatoria.';

            $this->redirect(
                'admin/escuela/editar&id=' . $id
            );

            return;
        }

        if (strlen($cct) > 20) {

            $_SESSION['error'] =
                'La CCT no puede tener más de 20 caracteres.';

            $this->redirect(
                'admin/escuela/editar&id=' . $id
            );

            return;
        }


        if (
            $this->escuela->existeCctExcepto(
                $cct,
                $id
            )
        ) {

            $_SESSION['error'] =
                'Ya existe otra escuela registrada con esa CCT.';

            $this->redirect(
                'admin/escuela/editar&id=' . $id
            );

            return;
        }



        if ($nivel === '') {
            $nivel = 'MEDIA SUPERIOR';
        }

        if (
            $correo !== ''
            &&
            !filter_var(
                $correo,
                FILTER_VALIDATE_EMAIL
            )
        ) {

            $_SESSION['error'] =
                'El correo electrónico no es válido.';

            $this->redirect(
                'admin/escuela/editar&id=' . $id
            );

            return;
        }

        if (
            !in_array(
                $estado,
                [
                    'ACTIVA',
                    'INACTIVA'
                ],
                true
            )
        ) {
            $estado = 'ACTIVA';
        }


        if (
            $nuevaPassword !== ''
            ||
            $confirmarPassword !== ''
        ) {

            if ($nuevaPassword === '') {

                $_SESSION['error'] =
                    'Debes escribir la nueva contraseña.';

                $this->redirect(
                    'admin/escuela/editar&id=' . $id
                );

                return;
            }

            if ($confirmarPassword === '') {

                $_SESSION['error'] =
                    'Debes confirmar la nueva contraseña.';

                $this->redirect(
                    'admin/escuela/editar&id=' . $id
                );

                return;
            }

            if (strlen($nuevaPassword) < 8) {

                $_SESSION['error'] =
                    'La nueva contraseña debe tener al menos 8 caracteres.';

                $this->redirect(
                    'admin/escuela/editar&id=' . $id
                );

                return;
            }

            if ($nuevaPassword !== $confirmarPassword) {

                $_SESSION['error'] =
                    'Las contraseñas no coinciden.';

                $this->redirect(
                    'admin/escuela/editar&id=' . $id
                );

                return;
            }
        }



        try {

            $actualizada =
                $this->escuela->actualizarAdmin(
                    $id,
                    $nombre,
                    $cct,
                    $nivel,
                    $telefono,
                    $correo,
                    $direccion,
                    $estado,
                    $nuevaPassword
                );

            if (!$actualizada) {

                $_SESSION['error'] =
                    'No fue posible actualizar los datos de la escuela.';

                $this->redirect(
                    'admin/escuela/editar&id=' . $id
                );

                return;
            }

            $this->escuela->actualizar(
                $id,
                $nombre,
                $entidad,
                $municipio,
                $telefono,
                $correo,
                $direccion
            );


            $directivosActualizados =
                $this->escuela->actualizarDirectivos(
                    $id,
                    $director,
                    $subdirector
                );

            if (!$directivosActualizados) {

                $_SESSION['error'] =
                    'La escuela se actualizó, pero no fue posible guardar los datos de los directivos.';

                $this->redirect(
                    'admin/escuela/editar&id=' . $id
                );

                return;
            }

            if ($nuevaPassword !== '') {

                $_SESSION['success'] =
                    'Los datos de la escuela y la contraseña se actualizaron correctamente.';

            } else {

                $_SESSION['success'] =
                    'Los datos de la escuela se actualizaron correctamente.';
            }

        } catch (Throwable $e) {

            $_SESSION['error'] =
                'No fue posible actualizar la escuela. Verifica los datos e inténtalo nuevamente.';
        }

        $this->redirect('admin/escuela');
    }


    public function cambiarEstado(): void
    {
        if (
            ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
        ) {
            $this->redirect('admin/escuela');
            return;
        }

        if (!Security::verifyCsrfToken()) {

            $_SESSION['error'] =
                'La solicitud no es válida o el token de seguridad ha expirado.';

            $this->redirect('admin/escuela');
            return;
        }

        $id = (int) (
            $_POST['id'] ?? 0
        );

        $estado = strtoupper(
            trim(
                (string) (
                    $_POST['estado'] ?? ''
                )
            )
        );

        if ($id <= 0) {

            $_SESSION['error'] =
                'La escuela seleccionada no es válida.';

            $this->redirect('admin/escuela');
            return;
        }

        if (
            !in_array(
                $estado,
                [
                    'ACTIVA',
                    'INACTIVA'
                ],
                true
            )
        ) {

            $_SESSION['error'] =
                'El estado seleccionado no es válido.';

            $this->redirect('admin/escuela');
            return;
        }

        $escuela =
            $this->escuela->buscarPorId($id);

        if (!$escuela) {

            $_SESSION['error'] =
                'No se encontró la escuela seleccionada.';

            $this->redirect('admin/escuela');
            return;
        }

        try {

            $actualizado =
                $this->escuela->cambiarEstado(
                    $id,
                    $estado
                );

            if (!$actualizado) {

                $_SESSION['error'] =
                    'No fue posible cambiar el estado de la escuela.';

                $this->redirect('admin/escuela');
                return;
            }

            if ($estado === 'ACTIVA') {

                $_SESSION['success'] =
                    'La escuela fue activada correctamente.';

            } else {

                $_SESSION['success'] =
                    'La escuela fue desactivada correctamente.';
            }

        } catch (Throwable $e) {

            $_SESSION['error'] =
                'No fue posible cambiar el estado de la escuela.';
        }

        $this->redirect('admin/escuela');
    }
}