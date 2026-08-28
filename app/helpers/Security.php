<?php

class Security
{

    public static function generarCSRF(): string
    {

        if(
            empty($_SESSION['csrf_token'])
        ){
            $_SESSION['csrf_token'] =
            bin2hex(
                random_bytes(32)
            );
        }

        return $_SESSION['csrf_token'];

    }

    public static function validarCSRF(
        string $token
    ): bool
    {


        if(
            !isset($_SESSION['csrf_token'])
        ){

            return false;

        }

        return hash_equals(

            $_SESSION['csrf_token'],

            $token

        );


    }

    public static function limpiar(
        string $dato
    ): string
    {

        return htmlspecialchars(

            trim($dato),

            ENT_QUOTES,

            'UTF-8'

        );


    }

    public static function limpiarArray(
        array $datos
    ): array
    {

        $resultado=[];

        foreach(
            $datos as $key=>$value
        ){


            if(
                is_string($value)
            ){

                $resultado[$key]
                =
                self::limpiar($value);
            }

        }

        return $resultado;
    }

    public static function generarPassword(
        int $longitud=10
    ): string
    {

        $caracteres =
        "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";

        $password="";

        for(
            $i=0;
            $i<$longitud;
            $i++
        ){

            $password .=

            $caracteres[
                random_int(
                    0,
                    strlen($caracteres)-1
                )
            ];

        }

        return $password;
    }


    public static function hashPassword(
        string $password
    ): string
    {


        return password_hash(

            $password,

            PASSWORD_DEFAULT

        );


    }

    public static function verificarPassword(

        string $password,

        string $hash

    ): bool
    {


        return password_verify(

            $password,

            $hash

        );


    }

    public static function validarCCT(
        string $cct
    ): bool
    {


        $cct =
        strtoupper(
            trim($cct)
        );

        return preg_match(

            '/^[0-9]{2}[A-Z]{3}[0-9]{4}[A-Z]{1}$/',

            $cct

        );

    }

    public static function nombreArchivo(
        string $nombre
    ): string
    {

        $nombre =
        strtolower(
            $nombre
        );

        $nombre =
        preg_replace(

            '/[^a-z0-9\._-]/',

            '',

            $nombre

        );

        return time()
        ."_"
        .$nombre;

    }

    public static function extensionPermitida(
        string $archivo
    ): bool
    {

        $permitidos=[

            "pdf",

            "jpg",

            "jpeg",

            "png"
        ];

        $extension =
        strtolower(

            pathinfo(

                $archivo,

                PATHINFO_EXTENSION

            )

        );

        return in_array(

            $extension,

            $permitidos

        );

    }

}