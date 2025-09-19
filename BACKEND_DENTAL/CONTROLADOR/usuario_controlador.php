<?php
require_once '../MODELO/usuario_modelo.php'; // HEREDO LO EL ARCHIVO DE LA RUTA //

$funcion = $_GET ['function'] ?? '';

switch ($funcion){

    case "agregar";

    agregarUsuarios();

    break;

    case "eliminar";
    
    eliminarUsuarios();

    break;

    case "obtener";

    obtenerUsuarios();
    break;
}

function obtenerUsuarios(){
$resultado = (new usuario())->obtenerUsuarioModelo();
echo json_encode($resultado);
}

function eliminarUsuarios(){
    $id = $_POST['id'];
$resultado = (new usuario())->eliminarUsuarioModelo($id);
echo json_encode($resultado);
}

function agregarUsuarios(){
    $user = $_POST['user'];
    $pass = $_POST['pass'];
$resultado = (new usuario())->agregarUsuarioModelo($user,$pass);
echo json_encode($resultado);
}

?>