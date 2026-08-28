<?php

declare(strict_types=1);

namespace app\controllers;

use app\core\Middleware;
use app\models\User;

class UsuarioController
{
    private User $user;

    public function __construct()
    {
        Middleware::admin();

        $this->user = new User();
    }

    public function index(): void
    {
        $revisores = $this->user->obtenerRevisores();

        require __DIR__
            . '/../views/usuario/index.php';
    }

    public function crearRevisor(): void
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {
            $this->redirect('usuario');
        }

        $usuario = trim(
            (string)(
                $_POST['usuario'] ?? ''
            )
        );

        $password = (string)(
            $_POST['password'] ?? ''
        );

        $passwordConfirmacion = (string)(
            $_POST['password_confirmacion'] ?? ''
        );


        if ($usuario === '') {

            $_SESSION['error'] =
                'Debes indicar el nombre de usuario.';

            $this->redirect('usuario');
        }


        if (
            !preg_match(
                '/^[a-zA-Z0-9._-]{3,50}$/',
                $usuario
            )
        ) {

            $_SESSION['error'] =
                'El nombre de usuario no es válido.';

            $this->redirect('usuario');
        }


        if (
            strlen($password) < 6
        ) {

            $_SESSION['error'] =
                'La contraseña debe tener al menos 6 caracteres.';

            $this->redirect('usuario');
        }


        if (
            $password !== $passwordConfirmacion
        ) {

            $_SESSION['error'] =
                'Las contraseñas no coinciden.';

            $this->redirect('usuario');
        }


        if (
            $this->user->existeUsuario($usuario)
        ) {

            $_SESSION['error'] =
                'El usuario ya existe.';

            $this->redirect('usuario');
        }


        try {

            $resultado =
                $this->user->crearRevisor(
                    $usuario,
                    $password
                );

            if ($resultado) {

                $_SESSION['success'] =
                    'Revisor creado correctamente.';

            } else {

                $_SESSION['error'] =
                    'No fue posible crear el revisor.';
            }

        } catch (\Throwable $e) {

            $_SESSION['error'] =
                'Ocurrió un error al crear el revisor.';
        }


        $this->redirect('usuario');
    }

    public function cambiarEstadoRevisor(): void
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {
            $this->redirect('usuario');
        }


        $id = (int)(
            $_POST['id'] ?? 0
        );


        if ($id <= 0) {

            $_SESSION['error'] =
                'Revisor no válido.';

            $this->redirect('usuario');
        }


        $revisor =
            $this->user->buscarRevisorPorId($id);


        if (!$revisor) {

            $_SESSION['error'] =
                'El revisor no existe.';

            $this->redirect('usuario');
        }


        try {

            $resultado =
                $this->user->cambiarEstadoRevisor($id);


            if (!$resultado) {

                $_SESSION['error'] =
                    'No fue posible cambiar el estado.';

                $this->redirect('usuario');
            }


            if (
                (int)$revisor['activo'] === 1
            ) {

                $_SESSION['success'] =
                    'Revisor desactivado correctamente.';

            } else {

                $_SESSION['success'] =
                    'Revisor activado correctamente.';
            }

        } catch (\Throwable $e) {

            $_SESSION['error'] =
                'Ocurrió un error al cambiar el estado.';
        }


        $this->redirect('usuario');
    }

    public function cambiarPassword(): void
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {
            $this->redirect('usuario');
        }


        $id = (int)(
            $_POST['id'] ?? 0
        );

        $password = (string)(
            $_POST['password'] ?? ''
        );

        $passwordConfirmacion = (string)(
            $_POST['password_confirmacion'] ?? ''
        );


        if ($id <= 0) {

            $_SESSION['error'] =
                'Revisor no válido.';

            $this->redirect('usuario');
        }


        if (
            strlen($password) < 6
        ) {

            $_SESSION['error'] =
                'La contraseña debe tener al menos 6 caracteres.';

            $this->redirect('usuario');
        }


        if (
            $password !== $passwordConfirmacion
        ) {

            $_SESSION['error'] =
                'Las contraseñas no coinciden.';

            $this->redirect('usuario');
        }


        $revisor =
            $this->user->buscarRevisorPorId($id);


        if (!$revisor) {

            $_SESSION['error'] =
                'El revisor no existe.';

            $this->redirect('usuario');
        }


        try {

            $resultado =
                $this->user->cambiarPassword(
                    $id,
                    $password
                );


            if ($resultado) {

                $_SESSION['success'] =
                    'Contraseña actualizada correctamente.';

            } else {

                $_SESSION['error'] =
                    'No fue posible actualizar la contraseña.';
            }

        } catch (\Throwable $e) {

            $_SESSION['error'] =
                'Ocurrió un error al actualizar la contraseña.';
        }


        $this->redirect('usuario');
    }

    private function redirect(
        string $url
    ): never {

        header(
            'Location: ?url=' .
            urlencode($url)
        );

        exit;
    }
}