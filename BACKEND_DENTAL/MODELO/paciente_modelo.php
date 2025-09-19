<?php
require_once '../CONEXION/conexion.php';  // HEREDO LO EL ARCHIVO DE LA RUTA //

class paciente
{



    function obtenerPacientesModelo()
    {
        $connection = connection();
        $sql = "SELECT * FROM paciente";
        $respuesta = $connection->query($sql);
        $paciente  = $respuesta->fetch_all(MYSQLI_ASSOC);
        return $paciente;
    }
}
