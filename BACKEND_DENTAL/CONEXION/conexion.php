<?php

function conexion()
{

    $host = "localhost";
    $usuario = "root";
    $password = "";
    $bd = "dental";
    $puerto = 3306;  // PUERTO PREDETERMINADO //
    $mysqli = new mysqli($host, $usuario, $password, $bd, $puerto);

    return $mysqli;

}



?>