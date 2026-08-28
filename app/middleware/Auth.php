<?php

namespace App\Middleware;


class Auth
{


public static function check()
{


if(!isset($_SESSION["usuario"]))
{

header(
"Location:?url=home"
);

exit;

}


}



public static function role($rol)
{


self::check();



if($_SESSION["usuario"]["rol"]!=$rol)
{

die("Acceso no autorizado");

}



}



}