<?php
require_once '../CONEXION/conexion.php';  // HEREDO LO EL ARCHIVO DE LA RUTA //

class usuario
{
    function obtenerUsuarioModelo()
    {
        $connection = connection();
        $sql = "SELECT * FROM usuario";
        $respuesta = $connection->query($sql);
        $usuario  = $respuesta->fetch_all(MYSQLI_ASSOC);
        return $usuario;
    }

    function agregarUsuarioModelo($user,$password)
    {
        $connection = connection();
        $sql = "INSERT INTO usuario values (0,'$user','$password');";
        $respuesta = $connection->query($sql);
        return $respuesta;
    }

    function eliminarUsuarioModelo($id)
    {
        $connection = connection();
        $sql = "DELETE FROM usuario WHERE id = '$id';";
        $respuesta = $connection->query($sql);
        return $respuesta;
    }


}
