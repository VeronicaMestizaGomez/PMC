<?php

class Session
{



    public static function iniciar(): void
    {


        if(session_status() === PHP_SESSION_NONE)
        {


            ini_set(
                'session.cookie_httponly',
                '1'
            );


            ini_set(
                'session.use_only_cookies',
                '1'
            );


            ini_set(
                'session.cookie_samesite',
                'Strict'
            );


            session_start();


        }


    }

    public static function crear(
        array $usuario
    ): void
    {


        session_regenerate_id(true);



        $_SESSION['usuario_id']
        =
        $usuario['id'];



        $_SESSION['usuario']
        =
        $usuario['usuario'];



        $_SESSION['rol']
        =
        $usuario['rol'];



        $_SESSION['inicio']
        =
        time();



        $_SESSION['actividad']
        =
        time();



    }

    public static function activa(): bool
    {


        if(
            !isset($_SESSION['usuario_id'])
        )
        {

            return false;

        }



        self::verificarTiempo();



        return true;


    }

    private static function verificarTiempo(): void
    {


        $limite =
        Config::SESSION_TIMEOUT;



        if(
            isset($_SESSION['actividad'])
        )
        {


            $inactividad =

            time()
            -
            $_SESSION['actividad'];



            if(
                $inactividad > $limite
            )
            {


                self::cerrar();



                header(
                    "Location:index.php"
                );


                exit;


            }


        }



        $_SESSION['actividad']
        =
        time();

    }

    public static function usuario()
    {


        return $_SESSION['usuario']
        ?? null;


    }

    public static function rol()
    {


        return $_SESSION['rol']
        ?? null;


    }

    public static function tieneRol(
        string $rol
    ): bool
    {

        return

        isset($_SESSION['rol'])

        &&

        $_SESSION['rol']===$rol;


    }

    public static function requerirLogin(): void
    {


        if(
            !self::activa()
        )
        {

            header(
                "Location:index.php"
            );

            exit;

        }


    }

    public static function cerrar(): void
    {

        $_SESSION=[];

        if(
            ini_get("session.use_cookies")
        )
        {

            $params =
            session_get_cookie_params();

            setcookie(

                session_name(),

                '',

                time()-42000,

                $params["path"],

                $params["domain"],

                $params["secure"],

                $params["httponly"]
            );

        }

        session_destroy();
    }

}