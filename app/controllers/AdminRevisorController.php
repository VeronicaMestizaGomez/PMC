<?php

declare(strict_types=1);

namespace app\controllers;

use app\core\Middleware;
use app\models\User;

class AdminRevisorController
{
    private User $user;

    public function __construct()
    {
        Middleware::admin();

        $this->user = new User();
    }

    public function index(): void
    {
        $revisores =
            $this->user->obtenerRevisores();


        $totalRevisores =
            count($revisores);


        $activos = 0;

        $inactivos = 0;


        foreach ($revisores as $revisor) {

            if (
                (int)(
                    $revisor['activo'] ?? 0
                ) === 1
            ) {

                $activos++;

            } else {

                $inactivos++;
            }
        }


        require __DIR__
            . '/../views/admin/revisores/index.php';
    }

    public function guardar(): void
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {
            $this->redirect(
                'usuario'
            );
        }


        $usuario = trim(
            (string)(
                $_POST['usuario'] ?? ''
            )
        );


        $password = (string)(
            $_POST['password'] ?? ''
        );


        $passwordConfirmar = (string)(
            $_POST['password_confirmar'] ?? ''
        );

        if ($usuario === '') {

            $_SESSION['error'] =
                'Debes escribir el usuario del revisor.';

            $this->redirect(
                'usuario'
            );
        }


        if (strlen($usuario) < 4) {

            $_SESSION['error'] =
                'El usuario debe tener al menos 4 caracteres.';

            $this->redirect(
                'usuario'
            );
        }

        if ($password === '') {

            $_SESSION['error'] =
                'Debes escribir una contraseña.';

            $this->redirect(
                'usuario'
            );
        }


        if (strlen($password) < 6) {

            $_SESSION['error'] =
                'La contraseña debe tener al menos 6 caracteres.';

            $this->redirect(
                'usuario'
            );
        }


        if (
            $password !==
            $passwordConfirmar
        ) {

            $_SESSION['error'] =
                'Las contraseñas no coinciden.';

            $this->redirect(
                'usuario'
            );
        }

        if (
            $this->user->existeUsuario(
                $usuario
            )
        ) {

            $_SESSION['error'] =
                'El usuario ya existe.';

            $this->redirect(
                'usuario'
            );
        }

        try {

            $resultado =
                $this->user->crearRevisor(
                    $usuario,
                    $password
                );


            if (!$resultado) {

                $_SESSION['error'] =
                    'No fue posible crear el revisor.';

                $this->redirect(
                    'usuario'
                );
            }


            $_SESSION['success'] =
                'Revisor creado correctamente.';

        } catch (\Throwable $e) {

            $_SESSION['error'] =
                'Ocurrió un error al crear el revisor.';
        }


        $this->redirect(
            'usuario'
        );
    }

    public function cambiarEstado(): void
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {
            $this->redirect(
                'usuario'
            );
        }


        $id = (int)(
            $_POST['id'] ?? 0
        );


        if ($id <= 0) {

            $_SESSION['error'] =
                'Revisor no válido.';

            $this->redirect(
                'usuario'
            );
        }


        $revisor =
            $this->user->buscarRevisorPorId(
                $id
            );


        if (!$revisor) {

            $_SESSION['error'] =
                'El revisor no existe.';

            $this->redirect(
                'usuario'
            );
        }


        try {

            $resultado =
                $this->user->cambiarEstadoRevisor(
                    $id
                );


            if (!$resultado) {

                $_SESSION['error'] =
                    'No fue posible cambiar el estado.';

                $this->redirect(
                    'usuario'
                );
            }


            $_SESSION['success'] =
                'Estado del revisor actualizado correctamente.';

        } catch (\Throwable $e) {

            $_SESSION['error'] =
                'Ocurrió un error al actualizar el estado.';
        }


        $this->redirect(
            'usuario'
        );
    }

    public function cambiarPassword(): void
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {
            $this->redirect(
                'usuario'
            );
        }


        $id = (int)(
            $_POST['id'] ?? 0
        );


        $password = (string)(
            $_POST['password'] ?? ''
        );


        $passwordConfirmar = (string)(
            $_POST['password_confirmar'] ?? ''
        );


        if ($id <= 0) {

            $_SESSION['error'] =
                'Revisor no válido.';

            $this->redirect(
                'usuario'
            );
        }


        $revisor =
            $this->user->buscarRevisorPorId(
                $id
            );


        if (!$revisor) {

            $_SESSION['error'] =
                'El revisor no existe.';

            $this->redirect(
                'usuario'
            );
        }


        if (strlen($password) < 6) {

            $_SESSION['error'] =
                'La contraseña debe tener al menos 6 caracteres.';

            $this->redirect(
                'usuario'
            );
        }


        if (
            $password !==
            $passwordConfirmar
        ) {

            $_SESSION['error'] =
                'Las contraseñas no coinciden.';

            $this->redirect(
                'usuario'
            );
        }


        try {

            $resultado =
                $this->user->cambiarPassword(
                    $id,
                    $password
                );


            if (!$resultado) {

                $_SESSION['error'] =
                    'No fue posible cambiar la contraseña.';

                $this->redirect(
                    'usuario'
                );
            }


            $_SESSION['success'] =
                'Contraseña actualizada correctamente.';

        } catch (\Throwable $e) {

            $_SESSION['error'] =
                'Ocurrió un error al cambiar la contraseña.';
        }


        $this->redirect(
            'usuario'
        );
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