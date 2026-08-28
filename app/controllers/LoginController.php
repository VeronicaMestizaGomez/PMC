<?php

declare(strict_types=1);

namespace app\controllers;

use app\core\Controller;
use app\core\Security;
use app\models\User;

class LoginController extends Controller
{
    private User $user;


    public function __construct()
    {
        $this->user = new User();
    }


    public function escuela(): void
    {
        $this->view(
            'home/index',
            [
                'csrf' => Security::csrfToken()
            ]
        );
    }


    public function revisor(): void
    {
        $this->view(
            'home/index',
            [
                'csrf' => Security::csrfToken()
            ]
        );
    }


    public function ingresarEscuela(): void
    {
        if (
            ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
        ) {
            $this->redirect('home');

            return;
        }


        $token = (string) (
            $_POST['csrf_token'] ?? ''
        );


        if (
            !Security::verifyCsrfToken($token)
        ) {

            $_SESSION['login_error'] =
                'La sesión de seguridad ha expirado. Recarga la página e inténtalo nuevamente.';

            $this->redirect('home');

            return;
        }


        $usuario = strtoupper(
            trim(
                (string) (
                    $_POST['usuario'] ?? ''
                )
            )
        );


        $password = (string) (
            $_POST['password'] ?? ''
        );


        if (
            $usuario === ''
            ||
            $password === ''
        ) {

            $_SESSION['login_error'] =
                'Debes ingresar CCT y contraseña.';

            $this->redirect('home');

            return;
        }


        $datos = $this->user
            ->findEscuelaByCCT(
                $usuario
            );


        if (!$datos) {

            $_SESSION['login_error'] =
                'Las credenciales son incorrectas.';

            $this->redirect('home');

            return;
        }


        if (
            empty($datos['password'])
            ||
            !password_verify(
                $password,
                $datos['password']
            )
        ) {

            $_SESSION['login_error'] =
                'Las credenciales son incorrectas.';

            $this->redirect('home');

            return;
        }



        $rol = strtoupper(
            trim(
                (string) (
                    $datos['rol'] ?? ''
                )
            )
        );


        if ($rol !== 'ESCUELA') {

            $_SESSION['login_error'] =
                'Las credenciales son incorrectas.';

            $this->redirect('home');

            return;
        }

        $escuelaId = (int) (
            $datos['escuela_id'] ?? 0
        );


        if ($escuelaId <= 0) {

            $_SESSION['login_error'] =
                'Las credenciales son incorrectas.';

            $this->redirect('home');

            return;
        }


        session_regenerate_id(true);


        $_SESSION['usuario_id'] =
            (int) $datos['id'];


        $_SESSION['usuario'] =
            $datos['usuario'] ?? $usuario;


        $_SESSION['rol'] =
            'ESCUELA';


        $_SESSION['escuela_id'] =
            $escuelaId;


        $_SESSION['escuela_nombre'] =
            $datos['nombre'] ?? '';


        $_SESSION['escuela_cct'] =
            $datos['cct'] ?? $usuario;


        $_SESSION['entidad'] =
            $datos['entidad'] ?? '';



        $this->user->actualizarLogin(
            (int) $datos['id']
        );


        unset(
            $_SESSION['login_error']
        );


        $this->redirect(
            'escuela/dashboard'
        );
    }


    public function ingresarRevisor(): void
    {
        if (
            ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
        ) {

            $this->redirect('home');

            return;
        }


        $token = (string) (
            $_POST['csrf_token'] ?? ''
        );


        if (
            !Security::verifyCsrfToken($token)
        ) {

            $_SESSION['login_error'] =
                'La sesión de seguridad ha expirado. Recarga la página e inténtalo nuevamente.';

            $this->redirect('home');

            return;
        }

        $usuario = trim(
            (string) (
                $_POST['usuario'] ?? ''
            )
        );


        $password = (string) (
            $_POST['password'] ?? ''
        );


        if (
            $usuario === ''
            ||
            $password === ''
        ) {

            $_SESSION['login_error'] =
                'Debes ingresar usuario y contraseña.';

            $this->redirect('home');

            return;
        }

        $datos = $this->user
            ->findByUsuario(
                $usuario
            );


        if (!$datos) {

            $_SESSION['login_error'] =
                'Las credenciales son incorrectas.';

            $this->redirect('home');

            return;
        }


        if (
            empty($datos['password'])
            ||
            !password_verify(
                $password,
                $datos['password']
            )
        ) {

            $_SESSION['login_error'] =
                'Las credenciales son incorrectas.';

            $this->redirect('home');

            return;
        }


        $rol = strtoupper(
            trim(
                (string) (
                    $datos['rol'] ?? ''
                )
            )
        );


        if (
            $rol !== 'REVISOR'
            &&
            $rol !== 'ADMIN'
        ) {

            $_SESSION['login_error'] =
                'Las credenciales son incorrectas.';

            $this->redirect('home');

            return;
        }

        session_regenerate_id(true);


        $_SESSION['usuario_id'] =
            (int) $datos['id'];


        $_SESSION['usuario'] =
            $datos['usuario'] ?? $usuario;


        $_SESSION['rol'] =
            $rol;


        $this->user->actualizarLogin(
            (int) $datos['id']
        );


        unset(
            $_SESSION['login_error']
        );


        if ($rol === 'ADMIN') {

            $this->redirect(
                'admin/dashboard'
            );

            return;
        }


        $this->redirect(
            'revisor/dashboard'
        );
    }

    public function logout(): void
    {
        $_SESSION = [];


        if (
            ini_get('session.use_cookies')
        ) {

            $params =
                session_get_cookie_params();


            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }


        session_destroy();


        header(
            'Location: ?url=home'
        );

        exit;
    }
}