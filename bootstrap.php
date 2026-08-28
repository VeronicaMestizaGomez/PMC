<?php

$config=require_once __DIR__.'/config/config.php';

date_default_timezone_set($config["timezone"]);

ini_set("display_errors",1);

error_reporting(E_ALL);

session_set_cookie_params([

    "lifetime"=>0,

    "path"=>"/",

    "secure"=>false,

    "httponly"=>true,

    "samesite"=>"Strict"

]);

if(session_status()==PHP_SESSION_NONE){

    session_start();

}