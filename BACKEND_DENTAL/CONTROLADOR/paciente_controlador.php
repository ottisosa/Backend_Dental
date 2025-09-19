<?php
require_once '../MODELO/paciente_modelo.php'; // HEREDO LO EL ARCHIVO DE LA RUTA //

$funcion = $_GET ['function'] ?? '';

switch ($funcion){

    case "agregar";

    break;

    case "eliminar";
    
    break;

    case "obtener";

    obtenerPacientes();
    break;
}

function obtenerPacientes(){
$resultadoPas = (new paciente())->obtenerPacientesModelo();
echo json_encode($resultadoPas);

}












?>